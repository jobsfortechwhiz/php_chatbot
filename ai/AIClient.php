<?php

class AIClient
{
    public static function ask($prompt)
    {
        switch (strtolower(AI_PROVIDER)) {

            case "grok":
                return GrokClient::ask($prompt);

            default:
                throw new Exception(
                    "Unknown AI Provider : " . AI_PROVIDER
                );
        }
    }
}