<?php


namespace Google\Service\DisplayVideo;

class ListAdAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'adAssets';
  protected $adAssetsType = AdAsset::class;
  protected $adAssetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAdAssets($adAssets)
  {
    $this->adAssets = $adAssets;
  }
  
  public function getAdAssets()
  {
    return $this->adAssets;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListAdAssetsResponse::class, 'Google_Service_DisplayVideo_ListAdAssetsResponse');
