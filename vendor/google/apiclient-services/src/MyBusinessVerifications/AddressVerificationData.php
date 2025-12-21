<?php


namespace Google\Service\MyBusinessVerifications;

class AddressVerificationData extends \Google\Model
{
  protected $addressType = PostalAddress::class;
  protected $addressDataType = '';
  
  public $business;
  
  public $expectedDeliveryDaysRegion;

  
  public function setAddress(PostalAddress $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setBusiness($business)
  {
    $this->business = $business;
  }
  
  public function getBusiness()
  {
    return $this->business;
  }
  
  public function setExpectedDeliveryDaysRegion($expectedDeliveryDaysRegion)
  {
    $this->expectedDeliveryDaysRegion = $expectedDeliveryDaysRegion;
  }
  
  public function getExpectedDeliveryDaysRegion()
  {
    return $this->expectedDeliveryDaysRegion;
  }
}


class_alias(AddressVerificationData::class, 'Google_Service_MyBusinessVerifications_AddressVerificationData');
