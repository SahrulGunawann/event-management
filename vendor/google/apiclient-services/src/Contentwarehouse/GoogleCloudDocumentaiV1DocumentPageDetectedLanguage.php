<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageDetectedLanguage extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1DocumentPageDetectedLanguage::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageDetectedLanguage');
