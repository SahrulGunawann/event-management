<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryComponent extends \Google\Collection
{
  
  public const TOPOLOGY_TYPE_TOPOLOGY_TYPE_UNSPECIFIED = 'TOPOLOGY_TYPE_UNSPECIFIED';
  
  public const TOPOLOGY_TYPE_TOPOLOGY_SCALE_UP = 'TOPOLOGY_SCALE_UP';
  
  public const TOPOLOGY_TYPE_TOPOLOGY_SCALE_OUT = 'TOPOLOGY_SCALE_OUT';
  protected $collection_key = 'resources';
  protected $applicationPropertiesType = SapDiscoveryComponentApplicationProperties::class;
  protected $applicationPropertiesDataType = '';
  protected $databasePropertiesType = SapDiscoveryComponentDatabaseProperties::class;
  protected $databasePropertiesDataType = '';
  
  public $haHosts;
  
  public $hostProject;
  
  public $region;
  protected $replicationSitesType = SapDiscoveryComponentReplicationSite::class;
  protected $replicationSitesDataType = 'array';
  protected $resourcesType = SapDiscoveryResource::class;
  protected $resourcesDataType = 'array';
  
  public $sid;
  
  public $topologyType;

  
  public function setApplicationProperties(SapDiscoveryComponentApplicationProperties $applicationProperties)
  {
    $this->applicationProperties = $applicationProperties;
  }
  
  public function getApplicationProperties()
  {
    return $this->applicationProperties;
  }
  
  public function setDatabaseProperties(SapDiscoveryComponentDatabaseProperties $databaseProperties)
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
  
  public function setHostProject($hostProject)
  {
    $this->hostProject = $hostProject;
  }
  
  public function getHostProject()
  {
    return $this->hostProject;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setReplicationSites($replicationSites)
  {
    $this->replicationSites = $replicationSites;
  }
  
  public function getReplicationSites()
  {
    return $this->replicationSites;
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


class_alias(SapDiscoveryComponent::class, 'Google_Service_WorkloadManager_SapDiscoveryComponent');
