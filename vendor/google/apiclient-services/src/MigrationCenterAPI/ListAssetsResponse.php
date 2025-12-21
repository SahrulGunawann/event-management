<?php


namespace Google\Service\MigrationCenterAPI;

class ListAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $assetsType = Asset::class;
  protected $assetsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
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
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListAssetsResponse::class, 'Google_Service_MigrationCenterAPI_ListAssetsResponse');
