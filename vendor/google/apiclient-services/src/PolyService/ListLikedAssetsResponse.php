<?php


namespace Google\Service\PolyService;

class ListLikedAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'assets';
  
  public $assets;
  protected $assetsType = Asset::class;
  protected $assetsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setAssets($assets)
  {
    $this->assets = $assets;
  }
  
  public function getAssets()
  {
    return $this->assets;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(ListLikedAssetsResponse::class, 'Google_Service_PolyService_ListLikedAssetsResponse');
