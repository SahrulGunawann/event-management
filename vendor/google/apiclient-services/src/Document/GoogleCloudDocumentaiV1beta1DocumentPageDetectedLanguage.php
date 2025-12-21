<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentPageDetectedLanguage extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1beta1DocumentPageDetectedLanguage::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentPageDetectedLanguage');
