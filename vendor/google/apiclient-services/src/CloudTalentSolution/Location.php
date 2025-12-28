<?php


namespace Google\Service\CloudTalentSolution;

class Location extends \Google\Model
{
  
  public const LOCATION_TYPE_LOCATION_TYPE_UNSPECIFIED = 'LOCATION_TYPE_UNSPECIFIED';
  
  public const LOCATION_TYPE_COUNTRY = 'COUNTRY';
  
  public const LOCATION_TYPE_ADMINISTRATIVE_AREA = 'ADMINISTRATIVE_AREA';
  
  public const LOCATION_TYPE_SUB_ADMINISTRATIVE_AREA = 'SUB_ADMINISTRATIVE_AREA';
  
  public const LOCATION_TYPE_LOCALITY = 'LOCALITY';
  
  public const LOCATION_TYPE_POSTAL_CODE = 'POSTAL_CODE';
  
  public const LOCATION_TYPE_SUB_LOCALITY = 'SUB_LOCALITY';
  
  public const LOCATION_TYPE_SUB_LOCALITY_1 = 'SUB_LOCALITY_1';
  
  public const LOCATION_TYPE_SUB_LOCALITY_2 = 'SUB_LOCALITY_2';
  
  public const LOCATION_TYPE_NEIGHBORHOOD = 'NEIGHBORHOOD';
  
  public const LOCATION_TYPE_STREET_ADDRESS = 'STREET_ADDRESS';
  protected $latLngType = LatLng::class;
  protected $latLngDataType = '';
  
  public $locationType;
  protected $postalAddressType = PostalAddress::class;
  protected $postalAddressDataType = '';
  
  public $radiusMiles;

  
  public function setLatLng(LatLng $latLng)
  {
    $this->latLng = $latLng;
  }
  
  public function getLatLng()
  {
    return $this->latLng;
  }
  
  public function setLocationType($locationType)
  {
    $this->locationType = $locationType;
  }
  
  public function getLocationType()
  {
    return $this->locationType;
  }
  
  public function setPostalAddress(PostalAddress $postalAddress)
  {
    $this->postalAddress = $postalAddress;
  }
  
  public function getPostalAddress()
  {
    return $this->postalAddress;
  }
  public function setRadiusMiles($radiusMiles)
  {
    $this->radiusMiles = $radiusMiles;
  }
  public function getRadiusMiles()
  {
    return $this->radiusMiles;
  }
}


class_alias(Location::class, 'Google_Service_CloudTalentSolution_Location');
