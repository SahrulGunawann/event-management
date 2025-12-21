<?php


namespace Google\Service\WorkloadManager;

class ListScannedResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'scannedResources';
  
  public $nextPageToken;
  protected $scannedResourcesType = ScannedResource::class;
  protected $scannedResourcesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setScannedResources($scannedResources)
  {
    $this->scannedResources = $scannedResources;
  }
  
  public function getScannedResources()
  {
    return $this->scannedResources;
  }
}


class_alias(ListScannedResourcesResponse::class, 'Google_Service_WorkloadManager_ListScannedResourcesResponse');
