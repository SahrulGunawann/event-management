<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaImportUserEventsResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  protected $errorsConfigType = GoogleCloudRetailV2alphaImportErrorsConfig::class;
  protected $errorsConfigDataType = '';
  protected $importSummaryType = GoogleCloudRetailV2alphaUserEventImportSummary::class;
  protected $importSummaryDataType = '';

  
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
  
  public function setImportSummary(GoogleCloudRetailV2alphaUserEventImportSummary $importSummary)
  {
    $this->importSummary = $importSummary;
  }
  
  public function getImportSummary()
  {
    return $this->importSummary;
  }
}


class_alias(GoogleCloudRetailV2alphaImportUserEventsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaImportUserEventsResponse');
