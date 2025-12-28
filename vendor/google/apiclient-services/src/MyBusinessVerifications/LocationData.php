<?php


namespace Google\Service\MyBusinessVerifications;

class LocationData extends \Google\Model
{
  protected $addressType = PostalAddress::class;
  protected $addressDataType = '';
  
  public $name;

  
  public function setAddress(PostalAddress $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(LocationData::class, 'Google_Service_MyBusinessVerifications_LocationData');
