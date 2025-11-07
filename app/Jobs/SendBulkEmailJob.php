<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Message;
use App\Mail\BulkMessage;

class SendBulkEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $recipient;
    protected $messageContent;

    public function __construct(User $recipient, Message $messageContent)
    {
        $this->recipient = $recipient;
        $this->messageContent = $messageContent;
    }

    public function handle()
    {
        
        // 1. Define placeholders and their values
        $placeholders = [
            '{{ student.name }}' => $this->recipient->name,
            '{{ student.email }}' => $this->recipient->email,
            '{{ student.id }}' => $this->recipient->student_id_number,
        ];
        
        // 2. Parse the Subject
        $parsedSubject = str_replace(
            array_keys($placeholders), 
            array_values($placeholders), 
            $this->messageContent->subject
        );

        // 3. Parse the Body
        $parsedBody = str_replace(
            array_keys($placeholders), 
            array_values($placeholders), 
            $this->messageContent->body
        );

        // 4. Apply line breaks AFTER replacement
        $parsedBody = nl2br($parsedBody);
        
        // --- END PARSING ---

        // 5. Create the Mailable with the parsed content
        $mailable = new BulkMessage($parsedSubject, $parsedBody);
        
        Mail::to($this->recipient->email)->send($mailable);
    }
}
