<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1SqlDatabaseSystemSpec extends \Google\Model
{
  
  public $databaseVersion;
  
  public $instanceHost;
  
  public $sqlEngine;

  
  public function setDatabaseVersion($databaseVersion)
  {
    $this->databaseVersion = $databaseVersion;
  }
  
  public function getDatabaseVersion()
  {
    return $this->databaseVersion;
  }
  
  public function setInstanceHost($instanceHost)
  {
    $this->instanceHost = $instanceHost;
  }
  
  public function getInstanceHost()
  {
    return $this->instanceHost;
  }
  
  public function setSqlEngine($sqlEngine)
  {
    $this->sqlEngine = $sqlEngine;
  }
  
  public function getSqlEngine()
  {
    return $this->sqlEngine;
  }
}


class_alias(GoogleCloudDatacatalogV1SqlDatabaseSystemSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1SqlDatabaseSystemSpec');
