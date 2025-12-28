<?php


namespace Google\Service\ShoppingContent;

class ListCollectionsResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $nextPageToken;
  protected $resourcesType = Collection::class;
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


class_alias(ListCollectionsResponse::class, 'Google_Service_ShoppingContent_ListCollectionsResponse');
