<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ArticleApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Article $article;

    /**
     * Create a new message instance.
     */
    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->subject('Il tuo articolo è stato pubblicato')
            ->view('emails.article-approved');
    }
}