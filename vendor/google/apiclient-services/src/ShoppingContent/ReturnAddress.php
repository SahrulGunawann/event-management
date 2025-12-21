<?php


namespace Google\Service\ShoppingContent;

class ReturnAddress extends \Google\Model
{
  protected $addressType = ReturnAddressAddress::class;
  protected $addressDataType = '';
  
  public $country;
  
  public $kind;
  
  public $label;
  
  public $phoneNumber;
  
  public $returnAddressId;

  
  public function setAddress(ReturnAddressAddress $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setReturnAddressId($returnAddressId)
  {
    $this->returnAddressId = $returnAddressId;
  }
  
  public function getReturnAddressId()
  {
    return $this->returnAddressId;
  }
}


class_alias(ReturnAddress::class, 'Google_Service_ShoppingContent_ReturnAddress');
