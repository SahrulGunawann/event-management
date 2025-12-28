<?php


namespace Google\Service\ShoppingContent;

class WarehouseBasedDeliveryTime extends \Google\Model
{
  
  public $carrier;
  
  public $carrierService;
  
  public $originAdministrativeArea;
  
  public $originCity;
  
  public $originCountry;
  
  public $originPostalCode;
  
  public $originStreetAddress;
  
  public $warehouseName;

  
  public function setCarrier($carrier)
  {
    $this->carrier = $carrier;
  }
  
  public function getCarrier()
  {
    return $this->carrier;
  }
  
  public function setCarrierService($carrierService)
  {
    $this->carrierService = $carrierService;
  }
  
  public function getCarrierService()
  {
    return $this->carrierService;
  }
  
  public function setOriginAdministrativeArea($originAdministrativeArea)
  {
    $this->originAdministrativeArea = $originAdministrativeArea;
  }
  
  public function getOriginAdministrativeArea()
  {
    return $this->originAdministrativeArea;
  }
  
  public function setOriginCity($originCity)
  {
    $this->originCity = $originCity;
  }
  
  public function getOriginCity()
  {
    return $this->originCity;
  }
  
  public function setOriginCountry($originCountry)
  {
    $this->originCountry = $originCountry;
  }
  
  public function getOriginCountry()
  {
    return $this->originCountry;
  }
  
  public function setOriginPostalCode($originPostalCode)
  {
    $this->originPostalCode = $originPostalCode;
  }
  
  public function getOriginPostalCode()
  {
    return $this->originPostalCode;
  }
  
  public function setOriginStreetAddress($originStreetAddress)
  {
    $this->originStreetAddress = $originStreetAddress;
  }
  
  public function getOriginStreetAddress()
  {
    return $this->originStreetAddress;
  }
  
  public function setWarehouseName($warehouseName)
  {
    $this->warehouseName = $warehouseName;
  }
  
  public function getWarehouseName()
  {
    return $this->warehouseName;
  }
}


class_alias(WarehouseBasedDeliveryTime::class, 'Google_Service_ShoppingContent_WarehouseBasedDeliveryTime');
