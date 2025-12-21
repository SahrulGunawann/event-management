<?php


namespace Google\Service\DataManager;

class AddressInfo extends \Google\Model
{
  
  public $familyName;
  
  public $givenName;
  
  public $postalCode;
  
  public $regionCode;

  
  public function setFamilyName($familyName)
  {
    $this->familyName = $familyName;
  }
  
  public function getFamilyName()
  {
    return $this->familyName;
  }
  
  public function setGivenName($givenName)
  {
    $this->givenName = $givenName;
  }
  
  public function getGivenName()
  {
    return $this->givenName;
  }
  
  public function setPostalCode($postalCode)
  {
    $this->postalCode = $postalCode;
  }
  
  public function getPostalCode()
  {
    return $this->postalCode;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(AddressInfo::class, 'Google_Service_DataManager_AddressInfo');
