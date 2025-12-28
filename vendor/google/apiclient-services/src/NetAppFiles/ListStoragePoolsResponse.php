<?php


namespace Google\Service\NetAppFiles;

class ListStoragePoolsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $storagePoolsType = StoragePool::class;
  protected $storagePoolsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setStoragePools($storagePools)
  {
    $this->storagePools = $storagePools;
  }
  
  public function getStoragePools()
  {
    return $this->storagePools;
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


class_alias(ListStoragePoolsResponse::class, 'Google_Service_NetAppFiles_ListStoragePoolsResponse');
