<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaImportUserEventsResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorConfigType = GoogleCloudDiscoveryengineV1alphaImportErrorConfig::class;
  protected $errorConfigDataType = '';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  
  public $joinedEventsCount;
  
  public $unjoinedEventsCount;

  
  public function setErrorConfig(GoogleCloudDiscoveryengineV1alphaImportErrorConfig $errorConfig)
  {
    $this->errorConfig = $errorConfig;
  }
  
  public function getErrorConfig()
  {
    return $this->errorConfig;
  }
  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  
  public function setJoinedEventsCount($joinedEventsCount)
  {
    $this->joinedEventsCount = $joinedEventsCount;
  }
  
  public function getJoinedEventsCount()
  {
    return $this->joinedEventsCount;
  }
  
  public function setUnjoinedEventsCount($unjoinedEventsCount)
  {
    $this->unjoinedEventsCount = $unjoinedEventsCount;
  }
  
  public function getUnjoinedEventsCount()
  {
    return $this->unjoinedEventsCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaImportUserEventsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaImportUserEventsResponse');
