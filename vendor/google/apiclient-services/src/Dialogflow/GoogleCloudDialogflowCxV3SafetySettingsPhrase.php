<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SafetySettingsPhrase extends \Google\Model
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


class_alias(GoogleCloudDialogflowCxV3SafetySettingsPhrase::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SafetySettingsPhrase');
