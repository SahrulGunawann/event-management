<?php


namespace Google\Service\DisplayVideo;

class UploadAdAssetRequest extends \Google\Model
{
  
  public const AD_ASSET_TYPE_AD_ASSET_TYPE_UNSPECIFIED = 'AD_ASSET_TYPE_UNSPECIFIED';
  
  public const AD_ASSET_TYPE_AD_ASSET_TYPE_IMAGE = 'AD_ASSET_TYPE_IMAGE';
  
  public const AD_ASSET_TYPE_AD_ASSET_TYPE_YOUTUBE_VIDEO = 'AD_ASSET_TYPE_YOUTUBE_VIDEO';
  
  public $adAssetType;
  
  public $filename;

  
  public function setAdAssetType($adAssetType)
  {
    $this->adAssetType = $adAssetType;
  }
  
  public function getAdAssetType()
  {
    return $this->adAssetType;
  }
  
  public function setFilename($filename)
  {
    $this->filename = $filename;
  }
  
  public function getFilename()
  {
    return $this->filename;
  }
}


class_alias(UploadAdAssetRequest::class, 'Google_Service_DisplayVideo_UploadAdAssetRequest');
