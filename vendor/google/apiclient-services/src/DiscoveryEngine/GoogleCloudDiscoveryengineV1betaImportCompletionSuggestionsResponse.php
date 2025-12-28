<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaImportCompletionSuggestionsResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorConfigType = GoogleCloudDiscoveryengineV1betaImportErrorConfig::class;
  protected $errorConfigDataType = '';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';

  
  public function setErrorConfig(GoogleCloudDiscoveryengineV1betaImportErrorConfig $errorConfig)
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
}


class_alias(GoogleCloudDiscoveryengineV1betaImportCompletionSuggestionsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaImportCompletionSuggestionsResponse');
