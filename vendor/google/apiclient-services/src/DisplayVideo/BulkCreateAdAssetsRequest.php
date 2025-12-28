<?php


namespace Google\Service\DisplayVideo;

class BulkCreateAdAssetsRequest extends \Google\Collection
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


class_alias(BulkCreateAdAssetsRequest::class, 'Google_Service_DisplayVideo_BulkCreateAdAssetsRequest');
