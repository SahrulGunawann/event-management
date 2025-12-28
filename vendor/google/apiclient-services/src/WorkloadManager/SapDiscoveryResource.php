<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryResource extends \Google\Collection
{
  
  public const RESOURCE_KIND_RESOURCE_KIND_UNSPECIFIED = 'RESOURCE_KIND_UNSPECIFIED';
  
  public const RESOURCE_KIND_RESOURCE_KIND_INSTANCE = 'RESOURCE_KIND_INSTANCE';
  
  public const RESOURCE_KIND_RESOURCE_KIND_DISK = 'RESOURCE_KIND_DISK';
  
  public const RESOURCE_KIND_RESOURCE_KIND_ADDRESS = 'RESOURCE_KIND_ADDRESS';
  
  public const RESOURCE_KIND_RESOURCE_KIND_FILESTORE = 'RESOURCE_KIND_FILESTORE';
  
  public const RESOURCE_KIND_RESOURCE_KIND_HEALTH_CHECK = 'RESOURCE_KIND_HEALTH_CHECK';
  
  public const RESOURCE_KIND_RESOURCE_KIND_FORWARDING_RULE = 'RESOURCE_KIND_FORWARDING_RULE';
  
  public const RESOURCE_KIND_RESOURCE_KIND_BACKEND_SERVICE = 'RESOURCE_KIND_BACKEND_SERVICE';
  
  public const RESOURCE_KIND_RESOURCE_KIND_SUBNETWORK = 'RESOURCE_KIND_SUBNETWORK';
  
  public const RESOURCE_KIND_RESOURCE_KIND_NETWORK = 'RESOURCE_KIND_NETWORK';
  
  public const RESOURCE_KIND_RESOURCE_KIND_PUBLIC_ADDRESS = 'RESOURCE_KIND_PUBLIC_ADDRESS';
  
  public const RESOURCE_KIND_RESOURCE_KIND_INSTANCE_GROUP = 'RESOURCE_KIND_INSTANCE_GROUP';
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_COMPUTE = 'RESOURCE_TYPE_COMPUTE';
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_STORAGE = 'RESOURCE_TYPE_STORAGE';
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_NETWORK = 'RESOURCE_TYPE_NETWORK';
  protected $collection_key = 'relatedResources';
  protected $instancePropertiesType = SapDiscoveryResourceInstanceProperties::class;
  protected $instancePropertiesDataType = '';
  
  public $relatedResources;
  
  public $resourceKind;
  
  public $resourceType;
  
  public $resourceUri;
  
  public $updateTime;

  
  public function setInstanceProperties(SapDiscoveryResourceInstanceProperties $instanceProperties)
  {
    $this->instanceProperties = $instanceProperties;
  }
  
  public function getInstanceProperties()
  {
    return $this->instanceProperties;
  }
  
  public function setRelatedResources($relatedResources)
  {
    $this->relatedResources = $relatedResources;
  }
  
  public function getRelatedResources()
  {
    return $this->relatedResources;
  }
  
  public function setResourceKind($resourceKind)
  {
    $this->resourceKind = $resourceKind;
  }
  
  public function getResourceKind()
  {
    return $this->resourceKind;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(SapDiscoveryResource::class, 'Google_Service_WorkloadManager_SapDiscoveryResource');
