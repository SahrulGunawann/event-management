<?php


namespace Google\Service\ShoppingContent;

class TestOrderAddress extends \Google\Collection
{
  protected $collection_key = 'streetAddress';
  
  public $country;
  
  public $fullAddress;
  
  public $isPostOfficeBox;
  
  public $locality;
  
  public $postalCode;
  
  public $recipientName;
  
  public $region;
  
  public $streetAddress;

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setFullAddress($fullAddress)
  {
    $this->fullAddress = $fullAddress;
  }
  
  public function getFullAddress()
  {
    return $this->fullAddress;
  }
  
  public function setIsPostOfficeBox($isPostOfficeBox)
  {
    $this->isPostOfficeBox = $isPostOfficeBox;
  }
  
  public function getIsPostOfficeBox()
  {
    return $this->isPostOfficeBox;
  }
  
  public function setLocality($locality)
  {
    $this->locality = $locality;
  }
  
  public function getLocality()
  {
    return $this->locality;
  }
  
  public function setPostalCode($postalCode)
  {
    $this->postalCode = $postalCode;
  }
  
  public function getPostalCode()
  {
    return $this->postalCode;
  }
  
  public function setRecipientName($recipientName)
  {
    $this->recipientName = $recipientName;
  }
  
  public function getRecipientName()
  {
    return $this->recipientName;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setStreetAddress($streetAddress)
  {
    $this->streetAddress = $streetAddress;
  }
  
  public function getStreetAddress()
  {
    return $this->streetAddress;
  }
}


class_alias(TestOrderAddress::class, 'Google_Service_ShoppingContent_TestOrderAddress');
