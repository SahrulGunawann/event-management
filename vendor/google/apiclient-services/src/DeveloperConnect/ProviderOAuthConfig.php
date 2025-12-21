<?php


namespace Google\Service\DeveloperConnect;

class ProviderOAuthConfig extends \Google\Collection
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
  
  public $scopes;
  
  public $systemProviderId;

  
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
}


class_alias(ProviderOAuthConfig::class, 'Google_Service_DeveloperConnect_ProviderOAuthConfig');
