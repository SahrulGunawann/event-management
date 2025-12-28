<?php


namespace Google\Service\PolyService;

class ListUserAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'userAssets';
  
  public $nextPageToken;
  
  public $totalSize;
  
  public $userAssets;
  protected $userAssetsType = UserAsset::class;
  protected $userAssetsDataType = 'array';

  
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
  
  public function setUserAssets($userAssets)
  {
    $this->userAssets = $userAssets;
  }
  
  public function getUserAssets()
  {
    return $this->userAssets;
  }
}


class_alias(ListUserAssetsResponse::class, 'Google_Service_PolyService_ListUserAssetsResponse');
