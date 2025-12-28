<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p2beta1TextAnnotationDetectedLanguage extends \Google\Model
{
  
  public $confidence;
  
  public $languageCode;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
}


class_alias(GoogleCloudVisionV1p2beta1TextAnnotationDetectedLanguage::class, 'Google_Service_Vision_GoogleCloudVisionV1p2beta1TextAnnotationDetectedLanguage');
