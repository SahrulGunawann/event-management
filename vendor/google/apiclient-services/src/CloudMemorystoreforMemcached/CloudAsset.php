<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class CloudAsset extends \Google\Model
{
  
  public $assetName;
  
  public $assetType;

  
  public function setAssetName($assetName)
  {
    $this->assetName = $assetName;
  }
  
  public function getAssetName()
  {
    return $this->assetName;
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


class_alias(CloudAsset::class, 'Google_Service_CloudMemorystoreforMemcached_CloudAsset');
