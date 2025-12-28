<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MetricxSpec extends \Google\Model
{
  
  public const VERSION_METRICX_VERSION_UNSPECIFIED = 'METRICX_VERSION_UNSPECIFIED';
  
  public const VERSION_METRICX_24_REF = 'METRICX_24_REF';
  
  public const VERSION_METRICX_24_SRC = 'METRICX_24_SRC';
  
  public const VERSION_METRICX_24_SRC_REF = 'METRICX_24_SRC_REF';
  
  public $sourceLanguage;
  
  public $targetLanguage;
  
  public $version;

  
  public function setSourceLanguage($sourceLanguage)
  {
    $this->sourceLanguage = $sourceLanguage;
  }
  
  public function getSourceLanguage()
  {
    return $this->sourceLanguage;
  }
  
  public function setTargetLanguage($targetLanguage)
  {
    $this->targetLanguage = $targetLanguage;
  }
  
  public function getTargetLanguage()
  {
    return $this->targetLanguage;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudAiplatformV1MetricxSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MetricxSpec');
