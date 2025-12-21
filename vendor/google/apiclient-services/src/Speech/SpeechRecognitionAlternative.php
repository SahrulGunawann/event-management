<?php


namespace Google\Service\Speech;

class SpeechRecognitionAlternative extends \Google\Collection
{
  protected $collection_key = 'words';
  
  public $confidence;
  
  public $transcript;
  protected $wordsType = WordInfo::class;
  protected $wordsDataType = 'array';

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setTranscript($transcript)
  {
    $this->transcript = $transcript;
  }
  
  public function getTranscript()
  {
    return $this->transcript;
  }
  
  public function setWords($words)
  {
    $this->words = $words;
  }
  
  public function getWords()
  {
    return $this->words;
  }
}


class_alias(SpeechRecognitionAlternative::class, 'Google_Service_Speech_SpeechRecognitionAlternative');
