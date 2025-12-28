<?php


namespace Google\Service\WorkloadManager;

class SapComponent extends \Google\Collection
{
  
  public const TOPOLOGY_TYPE_TOPOLOGY_TYPE_UNSPECIFIED = 'TOPOLOGY_TYPE_UNSPECIFIED';
  
  public const TOPOLOGY_TYPE_TOPOLOGY_SCALE_UP = 'TOPOLOGY_SCALE_UP';
  
  public const TOPOLOGY_TYPE_TOPOLOGY_SCALE_OUT = 'TOPOLOGY_SCALE_OUT';
  protected $collection_key = 'resources';
  protected $databasePropertiesType = DatabaseProperties::class;
  protected $databasePropertiesDataType = '';
  
  public $haHosts;
  protected $resourcesType = CloudResource::class;
  protected $resourcesDataType = 'array';
  
  public $sid;
  
  public $topologyType;

  
  public function setDatabaseProperties(DatabaseProperties $databaseProperties)
  {
    $this->databaseProperties = $databaseProperties;
  }
  
  public function getDatabaseProperties()
  {
    return $this->databaseProperties;
  }
  
  public function setHaHosts($haHosts)
  {
    $this->haHosts = $haHosts;
  }
  
  public function getHaHosts()
  {
    return $this->haHosts;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setSid($sid)
  {
    $this->sid = $sid;
  }
  
  public function getSid()
  {
    return $this->sid;
  }
  
  public function setTopologyType($topologyType)
  {
    $this->topologyType = $topologyType;
  }
  
  public function getTopologyType()
  {
    return $this->topologyType;
  }
}


class_alias(SapComponent::class, 'Google_Service_WorkloadManager_SapComponent');
