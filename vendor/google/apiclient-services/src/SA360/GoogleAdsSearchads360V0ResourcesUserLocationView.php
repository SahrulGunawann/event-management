<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesUserLocationView extends \Google\Model
{
  
  public $countryCriterionId;
  
  public $resourceName;
  
  public $targetingLocation;

  
  public function setCountryCriterionId($countryCriterionId)
  {
    $this->countryCriterionId = $countryCriterionId;
  }
  
  public function getCountryCriterionId()
  {
    return $this->countryCriterionId;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setTargetingLocation($targetingLocation)
  {
    $this->targetingLocation = $targetingLocation;
  }
  
  public function getTargetingLocation()
  {
    return $this->targetingLocation;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesUserLocationView::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesUserLocationView');
