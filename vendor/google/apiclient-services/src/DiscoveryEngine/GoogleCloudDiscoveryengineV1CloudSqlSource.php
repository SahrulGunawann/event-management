<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CloudSqlSource extends \Google\Model
{
  
  public $databaseId;
  
  public $gcsStagingDir;
  
  public $instanceId;
  
  public $offload;
  
  public $projectId;
  
  public $tableId;

  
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
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setOffload($offload)
  {
    $this->offload = $offload;
  }
  
  public function getOffload()
  {
    return $this->offload;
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


class_alias(GoogleCloudDiscoveryengineV1CloudSqlSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CloudSqlSource');
