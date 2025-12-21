<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleTypeLocalizedText extends \Google\Model
{
  
  public $languageCode;
  
  public $text;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleTypeLocalizedText::class, 'Google_Service_PaymentsResellerSubscription_GoogleTypeLocalizedText');
