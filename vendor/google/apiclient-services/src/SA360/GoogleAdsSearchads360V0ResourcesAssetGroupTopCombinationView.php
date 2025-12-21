<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAssetGroupTopCombinationView extends \Google\Collection
{
  protected $collection_key = 'assetGroupTopCombinations';
  protected $assetGroupTopCombinationsType = GoogleAdsSearchads360V0ResourcesAssetGroupAssetCombinationData::class;
  protected $assetGroupTopCombinationsDataType = 'array';
  
  public $resourceName;

  
  public function setAssetGroupTopCombinations($assetGroupTopCombinations)
  {
    $this->assetGroupTopCombinations = $assetGroupTopCombinations;
  }
  
  public function getAssetGroupTopCombinations()
  {
    return $this->assetGroupTopCombinations;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAssetGroupTopCombinationView::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAssetGroupTopCombinationView');
