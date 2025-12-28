<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAssetGroupAssetCombinationData extends \Google\Collection
{
  protected $collection_key = 'assetCombinationServedAssets';
  protected $assetCombinationServedAssetsType = GoogleAdsSearchads360V0CommonAssetUsage::class;
  protected $assetCombinationServedAssetsDataType = 'array';

  
  public function setAssetCombinationServedAssets($assetCombinationServedAssets)
  {
    $this->assetCombinationServedAssets = $assetCombinationServedAssets;
  }
  
  public function getAssetCombinationServedAssets()
  {
    return $this->assetCombinationServedAssets;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAssetGroupAssetCombinationData::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAssetGroupAssetCombinationData');
