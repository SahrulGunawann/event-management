<?php


namespace Google\Service\ShoppingContent;

class CarriersCarrier extends \Google\Collection
{
  protected $collection_key = 'services';
  
  public $country;
  
  public $eddServices;
  
  public $name;
  
  public $services;

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setEddServices($eddServices)
  {
    $this->eddServices = $eddServices;
  }
  
  public function getEddServices()
  {
    return $this->eddServices;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(CarriersCarrier::class, 'Google_Service_ShoppingContent_CarriersCarrier');
