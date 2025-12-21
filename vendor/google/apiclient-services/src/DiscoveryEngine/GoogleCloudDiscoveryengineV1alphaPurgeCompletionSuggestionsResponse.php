<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaPurgeCompletionSuggestionsResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  
  public $purgeSucceeded;

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  
  public function setPurgeSucceeded($purgeSucceeded)
  {
    $this->purgeSucceeded = $purgeSucceeded;
  }
  
  public function getPurgeSucceeded()
  {
    return $this->purgeSucceeded;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaPurgeCompletionSuggestionsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaPurgeCompletionSuggestionsResponse');
