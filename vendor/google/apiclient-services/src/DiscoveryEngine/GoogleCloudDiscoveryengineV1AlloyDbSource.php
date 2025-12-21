<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AlloyDbSource extends \Google\Model
{
  
  public $clusterId;
  
  public $databaseId;
  
  public $gcsStagingDir;
  
  public $locationId;
  
  public $projectId;
  
  public $tableId;

  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setGcsStagingDir($gcsStagingDir)
  {
    $this->gcsStagingDir = $gcsStagingDir;
  }
  
  public function getGcsStagingDir()
  {
    return $this->gcsStagingDir;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AlloyDbSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AlloyDbSource');
