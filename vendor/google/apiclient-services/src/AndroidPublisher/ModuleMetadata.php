<?php


namespace Google\Service\AndroidPublisher;

class ModuleMetadata extends \Google\Collection
{
  
  public const DELIVERY_TYPE_UNKNOWN_DELIVERY_TYPE = 'UNKNOWN_DELIVERY_TYPE';
  
  public const DELIVERY_TYPE_INSTALL_TIME = 'INSTALL_TIME';
  
  public const DELIVERY_TYPE_ON_DEMAND = 'ON_DEMAND';
  
  public const DELIVERY_TYPE_FAST_FOLLOW = 'FAST_FOLLOW';
  
  public const MODULE_TYPE_UNKNOWN_MODULE_TYPE = 'UNKNOWN_MODULE_TYPE';
  
  public const MODULE_TYPE_FEATURE_MODULE = 'FEATURE_MODULE';
  protected $collection_key = 'dependencies';
  
  public $deliveryType;
  
  public $dependencies;
  
  public $moduleType;
  
  public $name;
  protected $targetingType = ModuleTargeting::class;
  protected $targetingDataType = '';

  
  public function setDeliveryType($deliveryType)
  {
    $this->deliveryType = $deliveryType;
  }
  
  public function getDeliveryType()
  {
    return $this->deliveryType;
  }
  
  public function setDependencies($dependencies)
  {
    $this->dependencies = $dependencies;
  }
  
  public function getDependencies()
  {
    return $this->dependencies;
  }
  
  public function setModuleType($moduleType)
  {
    $this->moduleType = $moduleType;
  }
  
  public function getModuleType()
  {
    return $this->moduleType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTargeting(ModuleTargeting $targeting)
  {
    $this->targeting = $targeting;
  }
  
  public function getTargeting()
  {
    return $this->targeting;
  }
}


class_alias(ModuleMetadata::class, 'Google_Service_AndroidPublisher_ModuleMetadata');
