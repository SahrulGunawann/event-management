<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaBigtableSource extends \Google\Model
{
  protected $bigtableOptionsType = GoogleCloudDiscoveryengineV1betaBigtableOptions::class;
  protected $bigtableOptionsDataType = '';
  
  public $instanceId;
  
  public $projectId;
  
  public $tableId;

  
  public function setBigtableOptions(GoogleCloudDiscoveryengineV1betaBigtableOptions $bigtableOptions)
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


class_alias(GoogleCloudDiscoveryengineV1betaBigtableSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaBigtableSource');
