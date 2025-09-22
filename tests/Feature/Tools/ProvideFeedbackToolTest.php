<?php

use App\Mcp\Servers\MyAppServer;
use App\Mcp\Tools\ProvideFeedbackTool;

it('can create feedback', function (){
   $response = MyAppServer::tool(ProvideFeedbackTool::class,[
         'content' => 'This is a test feedback.'
    ]);
     $this->assertDatabaseHas('feedback', [
          'content' => 'This is a test feedback.',
   ]);
     $response->assertOk()
         ->assertSee('Thank you for your feedback! We appreciate you taking the time to help us improve our application.');
});