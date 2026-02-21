<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun , Postmark , AWS and more. This file provides the de facto
    | location for this type of information , allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env( 'POSTMARK_API_KEY' ),
    ],

    'resend' => [
        'key' => env( 'RESEND_API_KEY' ),
    ],

    'ses' => [
        'key' => env( 'AWS_ACCESS_KEY_ID' ),
        'secret' => env( 'AWS_SECRET_ACCESS_KEY' ),
        'region' => env( 'AWS_DEFAULT_REGION', 'us-east-1' ),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env( 'SLACK_BOT_USER_OAUTH_TOKEN' ),
            'channel' => env( 'SLACK_BOT_USER_DEFAULT_CHANNEL' ),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | External Service Integrations
    |--------------------------------------------------------------------------
    */

    'PhoneMessage' => [
        'url' => env( 'PHONE_MESSAGE_URL', 'https://text-agent.example.com' ),
        'sms' => 'sms/send',
    ],

    'LivekitDispatcher' => [
        'url' => env( 'LIVEKIT_DISPATCHER_URL' ),
        'registerOutboundTrunk' => 'trunk/outbound/register',
        'registerInboundTrunk' => 'trunk/inbound/register',
        'livekit' => [
            'url' => env( 'LIVEKIT_URL' ),
            'key' => env( 'LIVEKIT_API_KEY' ),
            'secret' => env( 'LIVEKIT_API_SECRET' ),
        ]
    ],

    'Elevenlabs' => [
        'url' => env( 'ELEVENLABS_URL', 'https://api.elevenlabs.io' ),
        'auth' => env( 'ELEVENLABS_API_KEY' ),
        'llm_model_id' => env( 'ELEVENLABS_LLM_MODEL_ID', 'gpt-4' ),
        'createAgent' => 'v1/agents',
        'updateAgent' => 'v1/agents/{agent_id}',
        'getAgent' => 'v1/agents/{agent_id}',
        'createKnowledgeFromUrl' => 'v1/knowledge/url',
        'deleteKnowledge' => 'v1/knowledge/{document_id}',
        'outboundCall' => 'v1/convai/outbound/call',
    ],

];
