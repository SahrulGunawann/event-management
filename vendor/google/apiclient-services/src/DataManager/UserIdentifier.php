<?php


namespace Google\Service\DataManager;

class UserIdentifier extends \Google\Model
{
  protected $addressType = AddressInfo::class;
  protected $addressDataType = '';
  
  public $emailAddress;
  
  public $phoneNumber;

  
  public function setAddress(AddressInfo $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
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


class_alias(UserIdentifier::class, 'Google_Service_DataManager_UserIdentifier');
