<?php


namespace Google\Service\Translate;

class LanguageCodePair extends \Google\Model
{
  
  public $sourceLanguageCode;
  
  public $targetLanguageCode;

  
  public function setSourceLanguageCode($sourceLanguageCode)
  {
    $this->sourceLanguageCode = $sourceLanguageCode;
  }
  
  public function getSourceLanguageCode()
  {
    return $this->sourceLanguageCode;
  }
  
  public function setTargetLanguageCode($targetLanguageCode)
  {
    $this->targetLanguageCode = $targetLanguageCode;
  }
  
  public function getTargetLanguageCode()
  {
    return $this->targetLanguageCode;
  }
}


class_alias(LanguageCodePair::class, 'Google_Service_Translate_LanguageCodePair');
