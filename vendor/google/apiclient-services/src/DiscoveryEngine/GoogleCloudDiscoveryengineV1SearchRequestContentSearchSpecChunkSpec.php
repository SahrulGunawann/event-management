<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpecChunkSpec extends \Google\Model
{
  
  public $numNextChunks;
  
  public $numPreviousChunks;

  
  public function setNumNextChunks($numNextChunks)
  {
    $this->numNextChunks = $numNextChunks;
  }
  
  public function getNumNextChunks()
  {
    return $this->numNextChunks;
  }
  
  public function setNumPreviousChunks($numPreviousChunks)
  {
    $this->numPreviousChunks = $numPreviousChunks;
  }
  
  public function getNumPreviousChunks()
  {
    return $this->numPreviousChunks;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpecChunkSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpecChunkSpec');
