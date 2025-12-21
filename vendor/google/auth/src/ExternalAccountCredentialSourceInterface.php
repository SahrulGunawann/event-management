<?php


namespace Google\Auth;

interface ExternalAccountCredentialSourceInterface
{
    public function fetchSubjectToken(?callable $httpHandler = null): string;
    public function getCacheKey(): ?string;
}
