<?php

namespace App\Action;

use App\Models\Feedback;

class CreateFeedbackAction
{
    public function handle(string $content)
    {
       return Feedback::query()
            ->create([
                'content' => $content,
            ]);
    }
}