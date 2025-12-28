<?php


namespace Google\Service\ShoppingContent;

class ListCollectionStatusesResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $nextPageToken;
  protected $resourcesType = CollectionStatus::class;
  protected $resourcesDataType = 'array';

  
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
}


class_alias(ListCollectionStatusesResponse::class, 'Google_Service_ShoppingContent_ListCollectionStatusesResponse');
