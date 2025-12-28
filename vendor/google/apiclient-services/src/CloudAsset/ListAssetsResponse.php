<?php


namespace Google\Service\CloudAsset;

class ListAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'assets';
  protected $assetsType = Asset::class;
  protected $assetsDataType = 'array';
  
  public $nextPageToken;
  
  public $readTime;

  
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
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
}


class_alias(ListAssetsResponse::class, 'Google_Service_CloudAsset_ListAssetsResponse');
