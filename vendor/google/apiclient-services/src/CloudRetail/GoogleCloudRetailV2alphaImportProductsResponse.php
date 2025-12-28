<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaImportProductsResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  protected $errorsConfigType = GoogleCloudRetailV2alphaImportErrorsConfig::class;
  protected $errorsConfigDataType = '';

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  
  public function setErrorsConfig(GoogleCloudRetailV2alphaImportErrorsConfig $errorsConfig)
  {
    $this->errorsConfig = $errorsConfig;
  }
  
  public function getErrorsConfig()
  {
    return $this->errorsConfig;
  }
}


class_alias(GoogleCloudRetailV2alphaImportProductsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaImportProductsResponse');
