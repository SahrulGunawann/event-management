<?php


namespace Google\Service\DeploymentManager;

class ResourcesListResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $nextPageToken;
  protected $resourcesType = DeploymentmanagerResource::class;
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


class_alias(ResourcesListResponse::class, 'Google_Service_DeploymentManager_ResourcesListResponse');
