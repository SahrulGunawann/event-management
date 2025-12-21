<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponse extends \Google\Collection
{
  protected $collection_key = 'failureSamples';
  
  public $failedUris;
  protected $failureSamplesType = GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponseFailureInfo::class;
  protected $failureSamplesDataType = 'array';

  
  public function setFailedUris($failedUris)
  {
    $this->failedUris = $failedUris;
  }
  
  public function getFailedUris()
  {
    return $this->failedUris;
  }
  
  public function setFailureSamples($failureSamples)
  {
    $this->failureSamples = $failureSamples;
  }
  
  public function getFailureSamples()
  {
    return $this->failureSamples;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponse');
