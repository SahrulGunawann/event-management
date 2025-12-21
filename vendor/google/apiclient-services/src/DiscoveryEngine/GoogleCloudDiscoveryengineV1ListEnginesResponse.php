<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListEnginesResponse extends \Google\Collection
{
  protected $collection_key = 'engines';
  protected $enginesType = GoogleCloudDiscoveryengineV1Engine::class;
  protected $enginesDataType = 'array';
  
  public $nextPageToken;

  
  public function setEngines($engines)
  {
    $this->engines = $engines;
  }
  
  public function getEngines()
  {
    return $this->engines;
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


class_alias(GoogleCloudDiscoveryengineV1ListEnginesResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListEnginesResponse');
