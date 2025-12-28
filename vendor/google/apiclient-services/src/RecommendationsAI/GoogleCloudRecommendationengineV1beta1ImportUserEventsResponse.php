<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1ImportUserEventsResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  protected $errorsConfigType = GoogleCloudRecommendationengineV1beta1ImportErrorsConfig::class;
  protected $errorsConfigDataType = '';
  protected $importSummaryType = GoogleCloudRecommendationengineV1beta1UserEventImportSummary::class;
  protected $importSummaryDataType = '';

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  
  public function setErrorsConfig(GoogleCloudRecommendationengineV1beta1ImportErrorsConfig $errorsConfig)
  {
    $this->errorsConfig = $errorsConfig;
  }
  
  public function getErrorsConfig()
  {
    return $this->errorsConfig;
  }
  
  public function setImportSummary(GoogleCloudRecommendationengineV1beta1UserEventImportSummary $importSummary)
  {
    $this->importSummary = $importSummary;
  }
  
  public function getImportSummary()
  {
    return $this->importSummary;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1ImportUserEventsResponse::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1ImportUserEventsResponse');
