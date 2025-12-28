<?php


namespace Google\Service\ShoppingContent;

class TestOrderPickupDetails extends \Google\Collection
{
  protected $collection_key = 'pickupPersons';
  
  public $locationCode;
  protected $pickupLocationAddressType = TestOrderAddress::class;
  protected $pickupLocationAddressDataType = '';
  
  public $pickupLocationType;
  protected $pickupPersonsType = TestOrderPickupDetailsPickupPerson::class;
  protected $pickupPersonsDataType = 'array';

  
  public function setLocationCode($locationCode)
  {
    $this->locationCode = $locationCode;
  }
  
  public function getLocationCode()
  {
    return $this->locationCode;
  }
  
  public function setPickupLocationAddress(TestOrderAddress $pickupLocationAddress)
  {
    $this->pickupLocationAddress = $pickupLocationAddress;
  }
  
  public function getPickupLocationAddress()
  {
    return $this->pickupLocationAddress;
  }
  
  public function setPickupLocationType($pickupLocationType)
  {
    $this->pickupLocationType = $pickupLocationType;
  }
  
  public function getPickupLocationType()
  {
    return $this->pickupLocationType;
  }
  
  public function setPickupPersons($pickupPersons)
  {
    $this->pickupPersons = $pickupPersons;
  }
  
  public function getPickupPersons()
  {
    return $this->pickupPersons;
  }
}


class_alias(TestOrderPickupDetails::class, 'Google_Service_ShoppingContent_TestOrderPickupDetails');
