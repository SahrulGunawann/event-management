<?php


namespace Google\Service\AppHub;

class Service extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_DETACHED = 'DETACHED';
  protected $attributesType = Attributes::class;
  protected $attributesDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $discoveredService;
  
  public $displayName;
  
  public $name;
  protected $servicePropertiesType = ServiceProperties::class;
  protected $servicePropertiesDataType = '';
  protected $serviceReferenceType = ServiceReference::class;
  protected $serviceReferenceDataType = '';
  
  public $state;
  
  public $uid;
  
  public $updateTime;

  
  public function setAttributes(Attributes $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDiscoveredService($discoveredService)
  {
    $this->discoveredService = $discoveredService;
  }
  
  public function getDiscoveredService()
  {
    return $this->discoveredService;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceProperties(ServiceProperties $serviceProperties)
  {
    $this->serviceProperties = $serviceProperties;
  }
  
  public function getServiceProperties()
  {
    return $this->serviceProperties;
  }
  
  public function setServiceReference(ServiceReference $serviceReference)
  {
    $this->serviceReference = $serviceReference;
  }
  
  public function getServiceReference()
  {
    return $this->serviceReference;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(Service::class, 'Google_Service_AppHub_Service');
