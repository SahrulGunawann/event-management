<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictInstanceTextExtractionPredictionInstance extends \Google\Model
{
  
  public $content;
  
  public $key;
  
  public $mimeType;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(GoogleCloudAiplatformV1SchemaPredictInstanceTextExtractionPredictionInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictInstanceTextExtractionPredictionInstance');
