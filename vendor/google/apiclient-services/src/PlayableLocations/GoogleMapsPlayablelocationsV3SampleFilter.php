<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3SampleFilter extends \Google\Collection
{
  protected $collection_key = 'includedTypes';
  public $includedTypes;
  public $maxLocationCount;
  protected $spacingType = GoogleMapsPlayablelocationsV3SampleSpacingOptions::class;
  protected $spacingDataType = '';

  public function setIncludedTypes($includedTypes)
  {
    $this->includedTypes = $includedTypes;
  }
  public function getIncludedTypes()
  {
    return $this->includedTypes;
  }
  public function setMaxLocationCount($maxLocationCount)
  {
    $this->maxLocationCount = $maxLocationCount;
  }
  public function getMaxLocationCount()
  {
    return $this->maxLocationCount;
  }
  
  public function setSpacing(GoogleMapsPlayablelocationsV3SampleSpacingOptions $spacing)
  {
    $this->spacing = $spacing;
  }
  
  public function getSpacing()
  {
    return $this->spacing;
  }
}


class_alias(GoogleMapsPlayablelocationsV3SampleFilter::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3SampleFilter');
