<?php


namespace Google\Service\MigrationCenterAPI;

class BatchUpdateAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'assets';
  protected $assetsType = Asset::class;
  protected $assetsDataType = 'array';

  
  public function setAssets($assets)
  {
    $this->assets = $assets;
  }
  
  public function getAssets()
  {
    return $this->assets;
  }
}


class_alias(BatchUpdateAssetsResponse::class, 'Google_Service_MigrationCenterAPI_BatchUpdateAssetsResponse');
