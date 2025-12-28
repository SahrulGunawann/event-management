<?php


namespace Google\Service\SecurityCommandCenter;

class ListValuedResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'valuedResources';
  
  public $nextPageToken;
  
  public $totalSize;
  protected $valuedResourcesType = ValuedResource::class;
  protected $valuedResourcesDataType = 'array';

  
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
  
  public function setValuedResources($valuedResources)
  {
    $this->valuedResources = $valuedResources;
  }
  
  public function getValuedResources()
  {
    return $this->valuedResources;
  }
}


class_alias(ListValuedResourcesResponse::class, 'Google_Service_SecurityCommandCenter_ListValuedResourcesResponse');
