<?php

namespace App\Jobs;

use App\Mail\CampaignMail;
use App\Models\{Campaign, CampaignRecipient, Unsubscribe, User};
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\RateLimited;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Throwable;

class SendEmailChunkJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries;

    public function __construct(public int $campaignId, public array $userIds)
    {
        $this->tries = (int) config('mailpipe.max_retries', 3) + 1;
    }

    public function middleware(): array
    {
        // per-campaign rate limiter (configure 'emails' in AppServiceProvider)
        return [(new RateLimited('emails'))->by('campaign:'.$this->campaignId)->releaseAfter(60)];
    }

    public function backoff(): array
    {
        return [60, 120, 300];
    }

    public function handle(): void
    {
        $campaign = Campaign::findOrFail($this->campaignId);

        // Bulk load users for this chunk
        $users = User::whereIn('id', $this->userIds)
            ->where('marketing_opt_in', true)
            ->get(['id','name','email']);

        foreach ($users as $user) {
            // Skip unsubscribed or missing email
            if (!$user->email || Unsubscribe::where('user_id', $user->id)->exists()) {
                CampaignRecipient::updateOrCreate(
                    ['campaign_id'=>$campaign->id, 'user_id'=>$user->id],
                    ['status'=>'skipped']
                );
                continue;
            }

            // Idempotent guard per (campaign,user)
            $cr = CampaignRecipient::firstOrCreate(
                ['campaign_id'=>$campaign->id, 'user_id'=>$user->id],
                ['status'=>'pending']
            );
            if ($cr->status === 'sent') {
                continue;
            }

            $unsubscribeUrl = URL::signedRoute('unsubscribe', [
                'uid' => $user->id,
                'cid' => $campaign->id,
            ]);

            try {
                Mail::to($user->email)->send(new CampaignMail([
                    'user' => $user,
                    'campaign' => $campaign,
                    'unsubscribe_url' => $unsubscribeUrl,
                ], $campaign->template_key));

                // Atomically mark recipient & bump counters
                DB::transaction(function () use ($cr, $campaign) {
                    $cr->update(['status'=>'sent','sent_at'=>now()]);
                    DB::table('campaigns')->whereKey($campaign->id)
                        ->update(['sent_count'=>DB::raw('sent_count+1')]);
                });
            } catch (Throwable $e) {
                DB::transaction(function () use ($cr, $campaign, $e) {
                    $cr->update([
                        'status'=>'failed',
                        'error_message'=>Str::limit($e->getMessage(), 255),
                    ]);
                    DB::table('campaigns')->whereKey($campaign->id)
                        ->update(['error_count'=>DB::raw('error_count+1')]);
                });

                throw $e;
            }
        }
    }
}
