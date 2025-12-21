<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictInstanceImageObjectDetectionPredictionInstance extends \Google\Model
{
  
  public $content;
  
  public $mimeType;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictInstanceImageObjectDetectionPredictionInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictInstanceImageObjectDetectionPredictionInstance');
