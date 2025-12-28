<?php


namespace Google\Service\AdSensePlatform;

class EventInfo extends \Google\Model
{
  protected $billingAddressType = Address::class;
  protected $billingAddressDataType = '';
  
  public $email;

  
  public function setBillingAddress(Address $billingAddress)
  {
    $this->billingAddress = $billingAddress;
  }
  
  public function getBillingAddress()
  {
    return $this->billingAddress;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
}


class_alias(EventInfo::class, 'Google_Service_AdSensePlatform_EventInfo');
