<?php


namespace Google\Service\Speech;

class SpeechRecognitionResult extends \Google\Collection
{
  protected $collection_key = 'alternatives';
  protected $alternativesType = SpeechRecognitionAlternative::class;
  protected $alternativesDataType = 'array';
  
  public $channelTag;
  
  public $languageCode;
  
  public $resultEndTime;

  
  public function setAlternatives($alternatives)
  {
    $this->alternatives = $alternatives;
  }
  
  public function getAlternatives()
  {
    return $this->alternatives;
  }
  
  public function setChannelTag($channelTag)
  {
    $this->channelTag = $channelTag;
  }
  
  public function getChannelTag()
  {
    return $this->channelTag;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setResultEndTime($resultEndTime)
  {
    $this->resultEndTime = $resultEndTime;
  }
  
  public function getResultEndTime()
  {
    return $this->resultEndTime;
  }
}


class_alias(SpeechRecognitionResult::class, 'Google_Service_Speech_SpeechRecognitionResult');
