<?php


namespace Google\Service\SecurityPosture;

class AssetDetails extends \Google\Model
{
  
  public $asset;
  
  public $assetType;

  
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


class_alias(AssetDetails::class, 'Google_Service_SecurityPosture_AssetDetails');
