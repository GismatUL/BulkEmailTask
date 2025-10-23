<?php

namespace App\Jobs;

use App\Models\Campaign;
use App\Models\CampainRecipient;
use App\Models\Unsubscribe;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailer;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;

class SendSingleEmailJob implements ShouldQueue {
    public function __construct(public int $campaignId, public int $userId) {}
    public function backoff(): array
    {
        return [60,120,300];
    }

    public function handle(RateLimiter $limiter, Mailer $mail): void {

        $key = "mailpipe:".date('YmdHi');
        $limit = (int) config('mailpipe.rate_per_min');
        if (!$limiter->attempt($key, $limit, fn()=>true, seconds:60)) {
            self::dispatch($this->campaignId, $this->userId)->delay(now()->addSeconds(5));
            return;
        }


        $cr = CampainRecipient::firstOrCreate([
            'campaign_id'=>$this->campaignId,
            'user_id'=>$this->userId,
        ], [ 'status'=>'pending' ]);


        if ($cr->status === 'sent') return;


        $user = User::find($this->userId);
        if (!$user || Unsubscribe::where('user_id',$user->id)->exists()) {
            $cr->update(['status'=>'skipped']); return;
        }


        $campaign = Campaign::findOrFail($this->campaignId);


        $url = URL::temporarySignedRoute('unsubscribe', now()->addDays(7), [
            'uid' => $user->id,
            'cid' => $campaign->id,
        ]);


        try {
            $mail->to($user->email)->send(new CampaignMaiL($campaign, $user, $url));
            $cr->update(['status'=>'sent','sent_at'=>now()]);
            Campaign::whereKey($campaign->id)->update(['sent_count'=>DB::raw('sent_count+1')]);
        } catch (\Throwable $e) {
            $cr->update(['status'=>'failed','error_message'=>Str::limit($e->getMessage(),255)]);
            Campaign::whereKey($campaign->id)->update(['error_count'=>DB::raw('error_count+1')]);
            throw $e;
        }
    }
}
