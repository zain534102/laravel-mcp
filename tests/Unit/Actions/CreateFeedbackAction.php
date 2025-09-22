<?php

use App\Action\CreateFeedbackAction;

it('can create feedback', function () {
   $action = app(CreateFeedbackAction::class);
    $feedback = $action->handle('This is a test feedback.');
    $this->assertDatabaseHas('feedback', [
        'id' => $feedback->id,
        'content' => 'This is a test feedback.',
    ]);
});