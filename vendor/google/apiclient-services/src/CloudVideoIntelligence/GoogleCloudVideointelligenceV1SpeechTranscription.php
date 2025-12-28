<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1SpeechTranscription extends \Google\Collection
{
  protected $collection_key = 'alternatives';
  protected $alternativesType = GoogleCloudVideointelligenceV1SpeechRecognitionAlternative::class;
  protected $alternativesDataType = 'array';
  
  public $languageCode;

  
  public function setAlternatives($alternatives)
  {
    $this->alternatives = $alternatives;
  }
  
  public function getAlternatives()
  {
    return $this->alternatives;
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


class_alias(GoogleCloudVideointelligenceV1SpeechTranscription::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1SpeechTranscription');
