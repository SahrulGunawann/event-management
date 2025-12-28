<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3SamplePlayableLocationsRequest extends \Google\Collection
{
  protected $collection_key = 'criteria';
  protected $areaFilterType = GoogleMapsPlayablelocationsV3SampleAreaFilter::class;
  protected $areaFilterDataType = '';
  protected $criteriaType = GoogleMapsPlayablelocationsV3SampleCriterion::class;
  protected $criteriaDataType = 'array';

  
  public function setAreaFilter(GoogleMapsPlayablelocationsV3SampleAreaFilter $areaFilter)
  {
    $this->areaFilter = $areaFilter;
  }
  
  public function getAreaFilter()
  {
    return $this->areaFilter;
  }
  
  public function setCriteria($criteria)
  {
    $this->criteria = $criteria;
  }
  
  public function getCriteria()
  {
    return $this->criteria;
  }
}


class_alias(GoogleMapsPlayablelocationsV3SamplePlayableLocationsRequest::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3SamplePlayableLocationsRequest');
