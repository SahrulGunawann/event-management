<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecTranslationGcsInputSource extends \Google\Model
{
  
  public $inputUri;

  
  public function setInputUri($inputUri)
  {
    $this->inputUri = $inputUri;
  }
  
  public function getInputUri()
  {
    return $this->inputUri;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecTranslationGcsInputSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecTranslationGcsInputSource');
