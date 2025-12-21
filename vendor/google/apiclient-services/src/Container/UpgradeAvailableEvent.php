<?php


namespace Google\Service\Container;

class UpgradeAvailableEvent extends \Google\Model
{
  
  public const RESOURCE_TYPE_UPGRADE_RESOURCE_TYPE_UNSPECIFIED = 'UPGRADE_RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_MASTER = 'MASTER';
  
  public const RESOURCE_TYPE_NODE_POOL = 'NODE_POOL';
  protected $releaseChannelType = ReleaseChannel::class;
  protected $releaseChannelDataType = '';
  
  public $resource;
  
  public $resourceType;
  
  public $version;

  
  public function setReleaseChannel(ReleaseChannel $releaseChannel)
  {
    $this->releaseChannel = $releaseChannel;
  }
  
  public function getReleaseChannel()
  {
    return $this->releaseChannel;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(UpgradeAvailableEvent::class, 'Google_Service_Container_UpgradeAvailableEvent');
