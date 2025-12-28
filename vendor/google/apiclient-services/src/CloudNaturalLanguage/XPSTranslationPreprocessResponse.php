<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTranslationPreprocessResponse extends \Google\Model
{
  
  public $parsedExampleCount;
  
  public $validExampleCount;

  
  public function setParsedExampleCount($parsedExampleCount)
  {
    $this->parsedExampleCount = $parsedExampleCount;
  }
  
  public function getParsedExampleCount()
  {
    return $this->parsedExampleCount;
  }
  
  public function setValidExampleCount($validExampleCount)
  {
    $this->validExampleCount = $validExampleCount;
  }
  
  public function getValidExampleCount()
  {
    return $this->validExampleCount;
  }
}


class_alias(XPSTranslationPreprocessResponse::class, 'Google_Service_CloudNaturalLanguage_XPSTranslationPreprocessResponse');
