<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ExportAnalyticsMetricsResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  protected $errorsConfigType = GoogleCloudRetailV2ExportErrorsConfig::class;
  protected $errorsConfigDataType = '';
  protected $outputResultType = GoogleCloudRetailV2OutputResult::class;
  protected $outputResultDataType = '';

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  
  public function setErrorsConfig(GoogleCloudRetailV2ExportErrorsConfig $errorsConfig)
  {
    $this->errorsConfig = $errorsConfig;
  }
  
  public function getErrorsConfig()
  {
    return $this->errorsConfig;
  }
  
  public function setOutputResult(GoogleCloudRetailV2OutputResult $outputResult)
  {
    $this->outputResult = $outputResult;
  }
  
  public function getOutputResult()
  {
    return $this->outputResult;
  }
}


class_alias(GoogleCloudRetailV2ExportAnalyticsMetricsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ExportAnalyticsMetricsResponse');
