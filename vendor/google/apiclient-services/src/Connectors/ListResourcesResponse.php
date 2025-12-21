<?php


namespace Google\Service\Connectors;

class ListResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $metadata;
  
  public $nextPageToken;
  protected $resourcesType = ConnectorsResource::class;
  protected $resourcesDataType = 'array';

  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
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


class_alias(ListResourcesResponse::class, 'Google_Service_Connectors_ListResourcesResponse');
