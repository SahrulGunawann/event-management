<?php


namespace Google\Service\CloudTalentSolution;

class LocationFilter extends \Google\Model
{
  
  public const TELECOMMUTE_PREFERENCE_TELECOMMUTE_PREFERENCE_UNSPECIFIED = 'TELECOMMUTE_PREFERENCE_UNSPECIFIED';
  
  public const TELECOMMUTE_PREFERENCE_TELECOMMUTE_EXCLUDED = 'TELECOMMUTE_EXCLUDED';
  
  public const TELECOMMUTE_PREFERENCE_TELECOMMUTE_ALLOWED = 'TELECOMMUTE_ALLOWED';
  
  public const TELECOMMUTE_PREFERENCE_TELECOMMUTE_JOBS_EXCLUDED = 'TELECOMMUTE_JOBS_EXCLUDED';
  
  public $address;
  
  public $distanceInMiles;
  protected $latLngType = LatLng::class;
  protected $latLngDataType = '';
  
  public $regionCode;
  
  public $telecommutePreference;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  public function setDistanceInMiles($distanceInMiles)
  {
    $this->distanceInMiles = $distanceInMiles;
  }
  public function getDistanceInMiles()
  {
    return $this->distanceInMiles;
  }
  
  public function setLatLng(LatLng $latLng)
  {
    $this->latLng = $latLng;
  }
  
  public function getLatLng()
  {
    return $this->latLng;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setTelecommutePreference($telecommutePreference)
  {
    $this->telecommutePreference = $telecommutePreference;
  }
  
  public function getTelecommutePreference()
  {
    return $this->telecommutePreference;
  }
}


class_alias(LocationFilter::class, 'Google_Service_CloudTalentSolution_LocationFilter');
