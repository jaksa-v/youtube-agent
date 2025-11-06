<?php

use App\Agents\YouTubeAgent;
use NeuronAI\Chat\Messages\ToolCallMessage;
use NeuronAI\Chat\Messages\ToolCallResultMessage;
use NeuronAI\Chat\Messages\UserMessage;

include __DIR__ . '/../vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__.'/..');
$dotenv->load();

$agent = YouTubeAgent::make();

$response = $agent->stream(new UserMessage("Hi, let me know who you are, and how you can help me."));

foreach ($response as $item) {
    echo $item;
}
echo PHP_EOL.PHP_EOL;

do {
    echo "You: ";
    $input = \mb_rtrim(\fgets(STDIN));

    if (empty($input)) {
        break;
    }

    $response = $agent->stream(new UserMessage($input));

    echo "Agent: ";
    foreach ($response as $item) {
        if ($item instanceof ToolCallMessage) {
            echo \array_reduce($item->getTools(), function($carry, $tool) {
                $carry .= "- Call tool: {$tool->getName()}\n";
                return $carry;
            }, '');
            continue;
        }

        if ($item instanceof ToolCallResultMessage) {
            continue;
        }

        echo $item;
    }
    echo PHP_EOL.PHP_EOL;
} while (true);
