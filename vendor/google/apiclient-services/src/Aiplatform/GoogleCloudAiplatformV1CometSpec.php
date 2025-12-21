<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CometSpec extends \Google\Model
{
  
  public const VERSION_COMET_VERSION_UNSPECIFIED = 'COMET_VERSION_UNSPECIFIED';
  
  public const VERSION_COMET_22_SRC_REF = 'COMET_22_SRC_REF';
  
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


class_alias(GoogleCloudAiplatformV1CometSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CometSpec');
