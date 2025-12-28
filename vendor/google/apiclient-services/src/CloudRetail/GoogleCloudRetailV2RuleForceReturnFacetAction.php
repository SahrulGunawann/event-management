<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RuleForceReturnFacetAction extends \Google\Collection
{
  protected $collection_key = 'facetPositionAdjustments';
  protected $facetPositionAdjustmentsType = GoogleCloudRetailV2RuleForceReturnFacetActionFacetPositionAdjustment::class;
  protected $facetPositionAdjustmentsDataType = 'array';

  
  public function setFacetPositionAdjustments($facetPositionAdjustments)
  {
    $this->facetPositionAdjustments = $facetPositionAdjustments;
  }
  
  public function getFacetPositionAdjustments()
  {
    return $this->facetPositionAdjustments;
  }
}


class_alias(GoogleCloudRetailV2RuleForceReturnFacetAction::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RuleForceReturnFacetAction');
