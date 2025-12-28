<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3SampleSpacingOptions extends \Google\Model
{
  public $minSpacingMeters;
  public $pointType;

  public function setMinSpacingMeters($minSpacingMeters)
  {
    $this->minSpacingMeters = $minSpacingMeters;
  }
  public function getMinSpacingMeters()
  {
    return $this->minSpacingMeters;
  }
  public function setPointType($pointType)
  {
    $this->pointType = $pointType;
  }
  public function getPointType()
  {
    return $this->pointType;
  }
}


class_alias(GoogleMapsPlayablelocationsV3SampleSpacingOptions::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3SampleSpacingOptions');
