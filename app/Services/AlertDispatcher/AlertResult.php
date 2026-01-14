<?php

namespace App\Services\AlertDispatcher;

class AlertResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $messageId = null,
        public readonly ?array $requestPayload = null,
        public readonly ?array $responsePayload = null,
        public readonly ?string $errorMessage = null,
    ) {}

    public static function success(?string $messageId = null, ?array $request = null, ?array $response = null): self
    {
        return new self(
            success: true,
            messageId: $messageId,
            requestPayload: $request,
            responsePayload: $response,
        );
    }

    public static function failure(string $errorMessage, ?array $request = null, ?array $response = null): self
    {
        return new self(
            success: false,
            errorMessage: $errorMessage,
            requestPayload: $request,
            responsePayload: $response,
        );
    }
}
