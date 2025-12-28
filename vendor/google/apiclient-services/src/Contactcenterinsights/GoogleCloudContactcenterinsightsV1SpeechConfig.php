<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1SpeechConfig extends \Google\Model
{
  
  public $speechRecognizer;

  
  public function setSpeechRecognizer($speechRecognizer)
  {
    $this->speechRecognizer = $speechRecognizer;
  }
  
  public function getSpeechRecognizer()
  {
    return $this->speechRecognizer;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1SpeechConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1SpeechConfig');
