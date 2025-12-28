<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1WebDetectionWebLabel extends \Google\Model
{
  
  public $label;
  
  public $languageCode;

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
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


class_alias(GoogleCloudVisionV1p4beta1WebDetectionWebLabel::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1WebDetectionWebLabel');
