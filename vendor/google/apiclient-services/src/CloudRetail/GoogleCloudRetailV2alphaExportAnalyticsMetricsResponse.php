<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaExportAnalyticsMetricsResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  protected $errorsConfigType = GoogleCloudRetailV2alphaExportErrorsConfig::class;
  protected $errorsConfigDataType = '';
  protected $outputResultType = GoogleCloudRetailV2alphaOutputResult::class;
  protected $outputResultDataType = '';

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  
  public function setErrorsConfig(GoogleCloudRetailV2alphaExportErrorsConfig $errorsConfig)
  {
    $this->errorsConfig = $errorsConfig;
  }
  
  public function getErrorsConfig()
  {
    return $this->errorsConfig;
  }
  
  public function setOutputResult(GoogleCloudRetailV2alphaOutputResult $outputResult)
  {
    $this->outputResult = $outputResult;
  }
  
  public function getOutputResult()
  {
    return $this->outputResult;
  }
}


class_alias(GoogleCloudRetailV2alphaExportAnalyticsMetricsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaExportAnalyticsMetricsResponse');
