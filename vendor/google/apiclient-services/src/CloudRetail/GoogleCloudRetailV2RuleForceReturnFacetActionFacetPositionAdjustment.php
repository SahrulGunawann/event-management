<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RuleForceReturnFacetActionFacetPositionAdjustment extends \Google\Model
{
  
  public $attributeName;
  
  public $position;

  
  public function setAttributeName($attributeName)
  {
    $this->attributeName = $attributeName;
  }
  
  public function getAttributeName()
  {
    return $this->attributeName;
  }
  
  public function setPosition($position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
}


class_alias(GoogleCloudRetailV2RuleForceReturnFacetActionFacetPositionAdjustment::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RuleForceReturnFacetActionFacetPositionAdjustment');
