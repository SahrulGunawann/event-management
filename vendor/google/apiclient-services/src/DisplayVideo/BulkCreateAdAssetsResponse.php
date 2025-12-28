<?php


namespace Google\Service\DisplayVideo;

class BulkCreateAdAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'adAssets';
  protected $adAssetsType = AdAsset::class;
  protected $adAssetsDataType = 'array';

  
  public function setAdAssets($adAssets)
  {
    $this->adAssets = $adAssets;
  }
  
  public function getAdAssets()
  {
    return $this->adAssets;
  }
}


class_alias(BulkCreateAdAssetsResponse::class, 'Google_Service_DisplayVideo_BulkCreateAdAssetsResponse');
