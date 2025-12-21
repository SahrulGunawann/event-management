<?php


namespace Google\Service\WorkloadManager;

class APILayerServer extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $name;
  
  public $osVersion;
  protected $resourcesType = CloudResource::class;
  protected $resourcesDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(APILayerServer::class, 'Google_Service_WorkloadManager_APILayerServer');
