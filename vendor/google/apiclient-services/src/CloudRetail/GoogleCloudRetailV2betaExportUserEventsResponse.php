<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2betaExportUserEventsResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  protected $errorsConfigType = GoogleCloudRetailV2betaExportErrorsConfig::class;
  protected $errorsConfigDataType = '';
  protected $outputResultType = GoogleCloudRetailV2betaOutputResult::class;
  protected $outputResultDataType = '';

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  
  public function setErrorsConfig(GoogleCloudRetailV2betaExportErrorsConfig $errorsConfig)
  {
    $this->errorsConfig = $errorsConfig;
  }
  
  public function getErrorsConfig()
  {
    return $this->errorsConfig;
  }
  
  public function setOutputResult(GoogleCloudRetailV2betaOutputResult $outputResult)
  {
    $this->outputResult = $outputResult;
  }
  
  public function getOutputResult()
  {
    return $this->outputResult;
  }
}


class_alias(GoogleCloudRetailV2betaExportUserEventsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2betaExportUserEventsResponse');
