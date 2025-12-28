<?php


namespace Google\Service\PolyService;

class UserAsset extends \Google\Model
{
  
  public $asset;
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


class_alias(UserAsset::class, 'Google_Service_PolyService_UserAsset');
