<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendReminders extends Command
{
    protected $signature = 'babytrack:remind {--days=3 : Remind this many days ahead}';
    protected $description = 'Email parents about appointments that are due soon or overdue';

    public function handle(): int
    {
        $n = 0;
        Appointment::with('baby.user')->whereNull('done_at')->whereNull('reminded_at')
            ->whereRaw('COALESCE(booked_for, due_date) <= ?', [now()->addDays((int) $this->option('days'))->toDateString()])
            ->each(function ($a) use (&$n) {
                $body = "Hello {$a->baby->user->name},\n\n{$a->baby->name} has \"{$a->title}\" due on {$a->due_date->format('d M Y')}.\n\nOpen BabyTrack to see the details.";
                Mail::raw($body, fn ($m) => $m->to($a->baby->user->email)->subject("Reminder: {$a->baby->name} - {$a->title}"));
                $a->update(['reminded_at' => now()]);
                $n++;
            });
        $this->info("Sent $n reminder(s).");
        return self::SUCCESS;
    }
}
