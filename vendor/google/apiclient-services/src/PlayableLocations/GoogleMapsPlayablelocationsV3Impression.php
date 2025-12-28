<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3Impression extends \Google\Model
{
  public $gameObjectType;
  public $impressionType;
  public $locationName;

  public function setGameObjectType($gameObjectType)
  {
    $this->gameObjectType = $gameObjectType;
  }
  public function getGameObjectType()
  {
    return $this->gameObjectType;
  }
  public function setImpressionType($impressionType)
  {
    $this->impressionType = $impressionType;
  }
  public function getImpressionType()
  {
    return $this->impressionType;
  }
  public function setLocationName($locationName)
  {
    $this->locationName = $locationName;
  }
  public function getLocationName()
  {
    return $this->locationName;
  }
}


class_alias(GoogleMapsPlayablelocationsV3Impression::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3Impression');
