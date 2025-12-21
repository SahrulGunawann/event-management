<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSpannerSource extends \Google\Model
{
  
  public $databaseId;
  
  public $enableDataBoost;
  
  public $instanceId;
  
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
  
  public function setEnableDataBoost($enableDataBoost)
  {
    $this->enableDataBoost = $enableDataBoost;
  }
  
  public function getEnableDataBoost()
  {
    return $this->enableDataBoost;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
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


class_alias(GoogleCloudDiscoveryengineV1betaSpannerSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSpannerSource');
