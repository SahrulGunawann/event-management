<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1p7beta1RelatedAsset extends \Google\Collection
{
  protected $collection_key = 'ancestors';
  
  public $ancestors;
  
  public $asset;
  
  public $assetType;

  
  public function setAncestors($ancestors)
  {
    $this->ancestors = $ancestors;
  }
  
  public function getAncestors()
  {
    return $this->ancestors;
  }
  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
}


class_alias(GoogleCloudAssetV1p7beta1RelatedAsset::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1p7beta1RelatedAsset');
