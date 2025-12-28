<?php


namespace Google\Service\ShoppingContent;

class PickupCarrierService extends \Google\Model
{
  
  public $carrierName;
  
  public $serviceName;

  
  public function setCarrierName($carrierName)
  {
    $this->carrierName = $carrierName;
  }
  
  public function getCarrierName()
  {
    return $this->carrierName;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
}


class_alias(PickupCarrierService::class, 'Google_Service_ShoppingContent_PickupCarrierService');
