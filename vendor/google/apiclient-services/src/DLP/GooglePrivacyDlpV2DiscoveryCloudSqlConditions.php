<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryCloudSqlConditions extends \Google\Collection
{
  protected $collection_key = 'types';
  
  public $databaseEngines;
  
  public $types;

  
  public function setDatabaseEngines($databaseEngines)
  {
    $this->databaseEngines = $databaseEngines;
  }
  
  public function getDatabaseEngines()
  {
    return $this->databaseEngines;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryCloudSqlConditions::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryCloudSqlConditions');
