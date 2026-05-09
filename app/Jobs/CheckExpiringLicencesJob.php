<?php

namespace App\Jobs;

use App\Mail\LicenceExpiryMail;
use App\Models\AppNotification;
use App\Models\Licence;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class CheckExpiringLicencesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $licences = Licence::with(['client', 'product'])
                            ->where('alert_sent', false)
                            ->where('expiry_date', '<=', now()->addDays(30))
                            ->where('expiry_date', '>=', now())
                            ->get();

        foreach ($licences as $licence) {
            // Send email to admin users
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                Mail::to($admin->email)->queue(new LicenceExpiryMail($licence));

                // In-app notification
                AppNotification::create([
                    'user_id' => $admin->id,
                    'title'   => 'Licence Expiring Soon',
                    'message' => "Licence {$licence->licence_key} for {$licence->client->name} expires on {$licence->expiry_date->format('d/m/Y')}.",
                    'type'    => 'warning',
                    'url'     => route('licences.show', $licence),
                ]);
            }

            $licence->update(['alert_sent' => true, 'status' => 'expiring_soon']);
        }
    }
}
