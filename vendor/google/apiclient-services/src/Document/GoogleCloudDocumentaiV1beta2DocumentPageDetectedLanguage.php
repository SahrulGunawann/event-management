<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentPageDetectedLanguage extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1beta2DocumentPageDetectedLanguage::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentPageDetectedLanguage');
