<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTextSentimentAnnotation extends \Google\Model
{
  
  public $annotationSpecId;
  
  public $displayName;
  
  public $sentiment;
  
  public $sentimentMax;

  
  public function setAnnotationSpecId($annotationSpecId)
  {
    $this->annotationSpecId = $annotationSpecId;
  }
  
  public function getAnnotationSpecId()
  {
    return $this->annotationSpecId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setSentiment($sentiment)
  {
    $this->sentiment = $sentiment;
  }
  
  public function getSentiment()
  {
    return $this->sentiment;
  }
  
  public function setSentimentMax($sentimentMax)
  {
    $this->sentimentMax = $sentimentMax;
  }
  
  public function getSentimentMax()
  {
    return $this->sentimentMax;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTextSentimentAnnotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTextSentimentAnnotation');
