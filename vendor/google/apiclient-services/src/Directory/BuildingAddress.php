<?php


namespace Google\Service\Directory;

class BuildingAddress extends \Google\Collection
{
  protected $collection_key = 'addressLines';
  
  public $addressLines;
  
  public $administrativeArea;
  
  public $languageCode;
  
  public $locality;
  
  public $postalCode;
  
  public $regionCode;
  
  public $sublocality;

  
  public function setAddressLines($addressLines)
  {
    $this->addressLines = $addressLines;
  }
  
  public function getAddressLines()
  {
    return $this->addressLines;
  }
  
  public function setAdministrativeArea($administrativeArea)
  {
    $this->administrativeArea = $administrativeArea;
  }
  
  public function getAdministrativeArea()
  {
    return $this->administrativeArea;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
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
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setSublocality($sublocality)
  {
    $this->sublocality = $sublocality;
  }
  
  public function getSublocality()
  {
    return $this->sublocality;
  }
}


class_alias(BuildingAddress::class, 'Google_Service_Directory_BuildingAddress');
