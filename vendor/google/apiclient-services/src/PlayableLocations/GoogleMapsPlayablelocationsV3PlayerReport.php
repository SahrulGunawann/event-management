<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3PlayerReport extends \Google\Collection
{
  protected $collection_key = 'reasons';
  public $languageCode;
  public $locationName;
  public $reasonDetails;
  public $reasons;

  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  public function setLocationName($locationName)
  {
    $this->locationName = $locationName;
  }
  public function getLocationName()
  {
    return $this->locationName;
  }
  public function setReasonDetails($reasonDetails)
  {
    $this->reasonDetails = $reasonDetails;
  }
  public function getReasonDetails()
  {
    return $this->reasonDetails;
  }
  public function setReasons($reasons)
  {
    $this->reasons = $reasons;
  }
  public function getReasons()
  {
    return $this->reasons;
  }
}


class_alias(GoogleMapsPlayablelocationsV3PlayerReport::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3PlayerReport');
