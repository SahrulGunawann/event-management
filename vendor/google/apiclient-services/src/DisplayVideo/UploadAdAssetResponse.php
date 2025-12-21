<?php


namespace Google\Service\DisplayVideo;

class UploadAdAssetResponse extends \Google\Model
{
  protected $adAssetType = AdAsset::class;
  protected $adAssetDataType = '';

  
  public function setAdAsset(AdAsset $adAsset)
  {
    $this->adAsset = $adAsset;
  }
  
  public function getAdAsset()
  {
    return $this->adAsset;
  }
}


class_alias(UploadAdAssetResponse::class, 'Google_Service_DisplayVideo_UploadAdAssetResponse');
