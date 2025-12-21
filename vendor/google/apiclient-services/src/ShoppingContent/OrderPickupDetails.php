<?php


namespace Google\Service\ShoppingContent;

class OrderPickupDetails extends \Google\Collection
{
  protected $collection_key = 'collectors';
  protected $addressType = OrderAddress::class;
  protected $addressDataType = '';
  protected $collectorsType = OrderPickupDetailsCollector::class;
  protected $collectorsDataType = 'array';
  
  public $locationId;
  
  public $pickupType;

  
  public function setAddress(OrderAddress $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setCollectors($collectors)
  {
    $this->collectors = $collectors;
  }
  
  public function getCollectors()
  {
    return $this->collectors;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setPickupType($pickupType)
  {
    $this->pickupType = $pickupType;
  }
  
  public function getPickupType()
  {
    return $this->pickupType;
  }
}


class_alias(OrderPickupDetails::class, 'Google_Service_ShoppingContent_OrderPickupDetails');
