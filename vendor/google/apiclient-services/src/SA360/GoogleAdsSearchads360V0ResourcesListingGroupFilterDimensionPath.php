<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionPath extends \Google\Collection
{
  protected $collection_key = 'dimensions';
  protected $dimensionsType = GoogleAdsSearchads360V0ResourcesListingGroupFilterDimension::class;
  protected $dimensionsDataType = 'array';

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionPath::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionPath');
