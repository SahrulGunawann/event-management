<?php


namespace Google\Service\DeveloperConnect;

class StartOAuthResponse extends \Google\Collection
{
  
  public const SYSTEM_PROVIDER_ID_SYSTEM_PROVIDER_UNSPECIFIED = 'SYSTEM_PROVIDER_UNSPECIFIED';
  
  public const SYSTEM_PROVIDER_ID_GITHUB = 'GITHUB';
  
  public const SYSTEM_PROVIDER_ID_GITLAB = 'GITLAB';
  
  public const SYSTEM_PROVIDER_ID_GOOGLE = 'GOOGLE';
  
  public const SYSTEM_PROVIDER_ID_SENTRY = 'SENTRY';
  
  public const SYSTEM_PROVIDER_ID_ROVO = 'ROVO';
  
  public const SYSTEM_PROVIDER_ID_NEW_RELIC = 'NEW_RELIC';
  
  public const SYSTEM_PROVIDER_ID_DATASTAX = 'DATASTAX';
  
  public const SYSTEM_PROVIDER_ID_DYNATRACE = 'DYNATRACE';
  protected $collection_key = 'scopes';
  
  public $authUri;
  
  public $clientId;
  
  public $codeChallenge;
  
  public $codeChallengeMethod;
  
  public $scopes;
  
  public $systemProviderId;
  
  public $ticket;

  
  public function setAuthUri($authUri)
  {
    $this->authUri = $authUri;
  }
  
  public function getAuthUri()
  {
    return $this->authUri;
  }
  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setCodeChallenge($codeChallenge)
  {
    $this->codeChallenge = $codeChallenge;
  }
  
  public function getCodeChallenge()
  {
    return $this->codeChallenge;
  }
  
  public function setCodeChallengeMethod($codeChallengeMethod)
  {
    $this->codeChallengeMethod = $codeChallengeMethod;
  }
  
  public function getCodeChallengeMethod()
  {
    return $this->codeChallengeMethod;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
  
  public function setSystemProviderId($systemProviderId)
  {
    $this->systemProviderId = $systemProviderId;
  }
  
  public function getSystemProviderId()
  {
    return $this->systemProviderId;
  }
  
  public function setTicket($ticket)
  {
    $this->ticket = $ticket;
  }
  
  public function getTicket()
  {
    return $this->ticket;
  }
}


class_alias(StartOAuthResponse::class, 'Google_Service_DeveloperConnect_StartOAuthResponse');
