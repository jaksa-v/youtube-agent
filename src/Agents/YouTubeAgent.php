<?php

namespace App\Agents;

use App\Agents\GetTranscriptionTool;
use NeuronAI\Agent;
use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\Providers\OpenAI\OpenAI;
use NeuronAI\SystemPrompt;

class YouTubeAgent extends Agent
{
    protected function provider(): AIProviderInterface
    {
        return new OpenAI(
            key: $_ENV['OPENAI_API_KEY'] ?? '',
            model: 'gpt-5'
        );
    }

    public function instructions(): string
    {
        return new SystemPrompt(
            background: ['You are an AI Agent specialized in writing YouTube video summaries.'],
            steps: [
                'You are an AI Agent specialized in writing YouTube video summaries.',
                'Use the tools you have available to retrieve the transcription of the video.',
                'Write the summary.'
            ],
            output: [
                'Write a summary in a paragraph without using lists. Use just fluent text.',
                'After the summary add a list of three sentences as the three most important take away from the video.'
            ],
        );
    }

    protected function tools(): array
    {
        return [
            new GetTranscriptionTool($_ENV['SUPADATA_API_KEY'])
        ];
    }
}
