<?php

namespace App\Mail;

use App\Models\EmailCampaign;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Admin → Course → Email Students থেকে পাঠানো ইমেইল।
 * subject / body তে {name} আর {course} প্রাপক অনুযায়ী বদলে যায়।
 */
class CourseAnnouncementMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public EmailCampaign $campaign,
        public ?string $studentName = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: html_entity_decode($this->campaign->personalize($this->campaign->subject, $this->studentName)),
        );
    }

    public function content(): Content
    {
        $setting = \App\Models\Setting::first();

        return new Content(
            view: 'emails.course-announcement',
            with: [
                'bodyHtml'   => $this->campaign->personalize($this->campaign->body, $this->studentName),
                'courseName' => $this->campaign->product->name ?? '',
                'siteName'   => $setting->title ?? config('app.name'),
                'logoUrl'    => !empty($setting?->header_logo) ? asset('storage/' . $setting->header_logo) : null,
                'courseUrl'  => $this->campaign->product ? route('user.courses.show', $this->campaign->product->slug) : url('/'),
            ],
        );
    }
}
