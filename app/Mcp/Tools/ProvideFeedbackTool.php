<?php

namespace App\Mcp\Tools;

use App\Action\CreateFeedbackAction;
use Illuminate\JsonSchema\JsonSchema;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class ProvideFeedbackTool extends Tool
{
    /**
     * The tool's description.
     */
    protected string $description = 'A tool to provide feedback about the application.';

    protected string $name = 'provide-feedback';

    /**
     * Handle the tool request.
     * @throws ValidationException
     */
    public function handle(Request $request, CreateFeedbackAction $action): Response
    {
        $request->validate([
            'content' => [
                'required',
                'string',
                'max:255'
            ]
        ]);
        $content = $request->string('content')
            ->value();
        $action->handle(
            content: $content,
        );
        return Response::text(<<<'MARKDOWN'
Thank you for your feedback! We appreciate you taking the time to help us improve our application.
MARKDOWN
    );
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'content' => $schema->string()
                ->description(<<<'MARKDOWN'
                        The feedback content provided by the user.  
                    MARKDOWN
                )
                ->required()
                ->max(255)
                ->min(1),
        ];
    }
}
