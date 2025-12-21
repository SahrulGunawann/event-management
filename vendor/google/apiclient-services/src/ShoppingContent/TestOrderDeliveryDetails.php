<?php


namespace Google\Service\ShoppingContent;

class TestOrderDeliveryDetails extends \Google\Model
{
  protected $addressType = TestOrderAddress::class;
  protected $addressDataType = '';
  
  public $isScheduledDelivery;
  
  public $phoneNumber;

  
  public function setAddress(TestOrderAddress $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setIsScheduledDelivery($isScheduledDelivery)
  {
    $this->isScheduledDelivery = $isScheduledDelivery;
  }
  
  public function getIsScheduledDelivery()
  {
    return $this->isScheduledDelivery;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
}


class_alias(TestOrderDeliveryDetails::class, 'Google_Service_ShoppingContent_TestOrderDeliveryDetails');
