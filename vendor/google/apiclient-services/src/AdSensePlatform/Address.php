<?php


namespace Google\Service\AdSensePlatform;

class Address extends \Google\Model
{
  
  public $address1;
  
  public $address2;
  
  public $city;
  
  public $company;
  
  public $contact;
  
  public $fax;
  
  public $phone;
  
  public $regionCode;
  
  public $state;
  
  public $zip;

  
  public function setAddress1($address1)
  {
    $this->address1 = $address1;
  }
  
  public function getAddress1()
  {
    return $this->address1;
  }
  
  public function setAddress2($address2)
  {
    $this->address2 = $address2;
  }
  
  public function getAddress2()
  {
    return $this->address2;
  }
  
  public function setCity($city)
  {
    $this->city = $city;
  }
  
  public function getCity()
  {
    return $this->city;
  }
  
  public function setCompany($company)
  {
    $this->company = $company;
  }
  
  public function getCompany()
  {
    return $this->company;
  }
  
  public function setContact($contact)
  {
    $this->contact = $contact;
  }
  
  public function getContact()
  {
    return $this->contact;
  }
  
  public function setFax($fax)
  {
    $this->fax = $fax;
  }
  
  public function getFax()
  {
    return $this->fax;
  }
  
  public function setPhone($phone)
  {
    $this->phone = $phone;
  }
  
  public function getPhone()
  {
    return $this->phone;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setZip($zip)
  {
    $this->zip = $zip;
  }
  
  public function getZip()
  {
    return $this->zip;
  }
}


class_alias(Address::class, 'Google_Service_AdSensePlatform_Address');
