<?php


namespace Google\Service\AndroidPublisher;

class AssetModuleMetadata extends \Google\Model
{
  
  public const DELIVERY_TYPE_UNKNOWN_DELIVERY_TYPE = 'UNKNOWN_DELIVERY_TYPE';
  
  public const DELIVERY_TYPE_INSTALL_TIME = 'INSTALL_TIME';
  
  public const DELIVERY_TYPE_ON_DEMAND = 'ON_DEMAND';
  
  public const DELIVERY_TYPE_FAST_FOLLOW = 'FAST_FOLLOW';
  
  public $deliveryType;
  
  public $name;

  
  public function setDeliveryType($deliveryType)
  {
    $this->deliveryType = $deliveryType;
  }
  
  public function getDeliveryType()
  {
    return $this->deliveryType;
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


class_alias(AssetModuleMetadata::class, 'Google_Service_AndroidPublisher_AssetModuleMetadata');
