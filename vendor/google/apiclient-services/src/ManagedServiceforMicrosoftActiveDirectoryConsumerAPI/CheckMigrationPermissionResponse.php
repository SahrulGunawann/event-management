<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class CheckMigrationPermissionResponse extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_NEEDS_MAINTENANCE = 'NEEDS_MAINTENANCE';
  protected $collection_key = 'onpremDomains';
  protected $onpremDomainsType = OnPremDomainSIDDetails::class;
  protected $onpremDomainsDataType = 'array';
  
  public $state;

  
  public function setOnpremDomains($onpremDomains)
  {
    $this->onpremDomains = $onpremDomains;
  }
  
  public function getOnpremDomains()
  {
    return $this->onpremDomains;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(CheckMigrationPermissionResponse::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_CheckMigrationPermissionResponse');
