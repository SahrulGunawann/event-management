<?php


namespace Google\Service\ShoppingContent;

class OrderDeliveryDetails extends \Google\Model
{
  protected $addressType = OrderAddress::class;
  protected $addressDataType = '';
  
  public $phoneNumber;

  
  public function setAddress(OrderAddress $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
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


class_alias(OrderDeliveryDetails::class, 'Google_Service_ShoppingContent_OrderDeliveryDetails');
