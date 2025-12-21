<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3SampleCriterion extends \Google\Model
{
  public $fieldsToReturn;
  protected $filterType = GoogleMapsPlayablelocationsV3SampleFilter::class;
  protected $filterDataType = '';
  public $gameObjectType;

  public function setFieldsToReturn($fieldsToReturn)
  {
    $this->fieldsToReturn = $fieldsToReturn;
  }
  public function getFieldsToReturn()
  {
    return $this->fieldsToReturn;
  }
  
  public function setFilter(GoogleMapsPlayablelocationsV3SampleFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  public function setGameObjectType($gameObjectType)
  {
    $this->gameObjectType = $gameObjectType;
  }
  public function getGameObjectType()
  {
    return $this->gameObjectType;
  }
}


class_alias(GoogleMapsPlayablelocationsV3SampleCriterion::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3SampleCriterion');
