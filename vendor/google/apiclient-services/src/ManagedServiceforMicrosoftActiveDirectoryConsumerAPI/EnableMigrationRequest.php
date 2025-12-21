<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class EnableMigrationRequest extends \Google\Collection
{
  protected $collection_key = 'migratingDomains';
  protected $migratingDomainsType = OnPremDomainDetails::class;
  protected $migratingDomainsDataType = 'array';

  
  public function setMigratingDomains($migratingDomains)
  {
    $this->migratingDomains = $migratingDomains;
  }
  
  public function getMigratingDomains()
  {
    return $this->migratingDomains;
  }
}


class_alias(EnableMigrationRequest::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_EnableMigrationRequest');
