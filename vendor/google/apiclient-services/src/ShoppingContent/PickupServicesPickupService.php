<?php


namespace Google\Service\ShoppingContent;

class PickupServicesPickupService extends \Google\Model
{
  
  public $carrierName;
  
  public $country;
  
  public $serviceName;

  
  public function setCarrierName($carrierName)
  {
    $this->carrierName = $carrierName;
  }
  
  public function getCarrierName()
  {
    return $this->carrierName;
  }
  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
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


class_alias(PickupServicesPickupService::class, 'Google_Service_ShoppingContent_PickupServicesPickupService');
