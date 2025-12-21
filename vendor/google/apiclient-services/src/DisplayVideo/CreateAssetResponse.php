<?php


namespace Google\Service\DisplayVideo;

class CreateAssetResponse extends \Google\Model
{
  protected $assetType = Asset::class;
  protected $assetDataType = '';

  
  public function setAsset(Asset $asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
}


class_alias(CreateAssetResponse::class, 'Google_Service_DisplayVideo_CreateAssetResponse');
