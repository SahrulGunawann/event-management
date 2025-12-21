<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1BigtableSource extends \Google\Model
{
  protected $bigtableOptionsType = GoogleCloudDiscoveryengineV1BigtableOptions::class;
  protected $bigtableOptionsDataType = '';
  
  public $instanceId;
  
  public $projectId;
  
  public $tableId;

  
  public function setBigtableOptions(GoogleCloudDiscoveryengineV1BigtableOptions $bigtableOptions)
  {
    $this->bigtableOptions = $bigtableOptions;
  }
  
  public function getBigtableOptions()
  {
    return $this->bigtableOptions;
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


class_alias(GoogleCloudDiscoveryengineV1BigtableSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1BigtableSource');
