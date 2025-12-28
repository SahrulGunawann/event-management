<?php


namespace Google\Service\GKEHub;

class ListFeaturesResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $nextPageToken;
  protected $resourcesType = Feature::class;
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


class_alias(ListFeaturesResponse::class, 'Google_Service_GKEHub_ListFeaturesResponse');
