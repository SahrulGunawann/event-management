<?php


namespace Google\Service\ChecksService;

class GoogleChecksAisafetyV1alphaTextInput extends \Google\Model
{
  
  public $content;
  
  public $languageCode;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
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


class_alias(GoogleChecksAisafetyV1alphaTextInput::class, 'Google_Service_ChecksService_GoogleChecksAisafetyV1alphaTextInput');
