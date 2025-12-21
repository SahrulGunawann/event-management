<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListDependenciesResponse extends \Google\Collection
{
  protected $collection_key = 'dependencies';
  protected $dependenciesType = GoogleCloudApihubV1Dependency::class;
  protected $dependenciesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDependencies($dependencies)
  {
    $this->dependencies = $dependencies;
  }
  
  public function getDependencies()
  {
    return $this->dependencies;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudApihubV1ListDependenciesResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListDependenciesResponse');
