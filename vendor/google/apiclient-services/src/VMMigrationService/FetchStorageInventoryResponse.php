<?php


namespace Google\Service\VMMigrationService;

class FetchStorageInventoryResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $nextPageToken;
  protected $resourcesType = SourceStorageResource::class;
  protected $resourcesDataType = 'array';
  
  public $updateTime;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(FetchStorageInventoryResponse::class, 'Google_Service_VMMigrationService_FetchStorageInventoryResponse');
