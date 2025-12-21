<?php


namespace Google\Service\WorkloadManager;

class CloudResource extends \Google\Model
{
  
  public const KIND_RESOURCE_KIND_UNSPECIFIED = 'RESOURCE_KIND_UNSPECIFIED';
  
  public const KIND_RESOURCE_KIND_INSTANCE = 'RESOURCE_KIND_INSTANCE';
  
  public const KIND_RESOURCE_KIND_DISK = 'RESOURCE_KIND_DISK';
  
  public const KIND_RESOURCE_KIND_ADDRESS = 'RESOURCE_KIND_ADDRESS';
  
  public const KIND_RESOURCE_KIND_FILESTORE = 'RESOURCE_KIND_FILESTORE';
  
  public const KIND_RESOURCE_KIND_HEALTH_CHECK = 'RESOURCE_KIND_HEALTH_CHECK';
  
  public const KIND_RESOURCE_KIND_FORWARDING_RULE = 'RESOURCE_KIND_FORWARDING_RULE';
  
  public const KIND_RESOURCE_KIND_BACKEND_SERVICE = 'RESOURCE_KIND_BACKEND_SERVICE';
  
  public const KIND_RESOURCE_KIND_SUBNETWORK = 'RESOURCE_KIND_SUBNETWORK';
  
  public const KIND_RESOURCE_KIND_NETWORK = 'RESOURCE_KIND_NETWORK';
  
  public const KIND_RESOURCE_KIND_PUBLIC_ADDRESS = 'RESOURCE_KIND_PUBLIC_ADDRESS';
  
  public const KIND_RESOURCE_KIND_INSTANCE_GROUP = 'RESOURCE_KIND_INSTANCE_GROUP';
  protected $instancePropertiesType = InstanceProperties::class;
  protected $instancePropertiesDataType = '';
  
  public $kind;
  
  public $name;

  
  public function setInstanceProperties(InstanceProperties $instanceProperties)
  {
    $this->instanceProperties = $instanceProperties;
  }
  
  public function getInstanceProperties()
  {
    return $this->instanceProperties;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(CloudResource::class, 'Google_Service_WorkloadManager_CloudResource');
