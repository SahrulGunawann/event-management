<?php


namespace Google\Service\MyBusinessAccountManagement;

class OrganizationInfo extends \Google\Model
{
  protected $addressType = PostalAddress::class;
  protected $addressDataType = '';
  
  public $phoneNumber;
  
  public $registeredDomain;

  
  public function setAddress(PostalAddress $address)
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
  
  public function setRegisteredDomain($registeredDomain)
  {
    $this->registeredDomain = $registeredDomain;
  }
  
  public function getRegisteredDomain()
  {
    return $this->registeredDomain;
  }
}


class_alias(OrganizationInfo::class, 'Google_Service_MyBusinessAccountManagement_OrganizationInfo');
