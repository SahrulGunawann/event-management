<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaListEnginesResponse extends \Google\Collection
{
  protected $collection_key = 'engines';
  protected $enginesType = GoogleCloudDiscoveryengineV1betaEngine::class;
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


class_alias(GoogleCloudDiscoveryengineV1betaListEnginesResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaListEnginesResponse');
