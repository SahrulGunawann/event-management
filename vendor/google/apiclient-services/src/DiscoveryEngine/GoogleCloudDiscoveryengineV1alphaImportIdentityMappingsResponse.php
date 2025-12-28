<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaImportIdentityMappingsResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaImportIdentityMappingsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaImportIdentityMappingsResponse');
