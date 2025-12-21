<?php


namespace Google\Service\Meet;

class TranscriptEntry extends \Google\Model
{
  
  public $endTime;
  
  public $languageCode;
  
  public $name;
  
  public $participant;
  
  public $startTime;
  
  public $text;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParticipant($participant)
  {
    $this->participant = $participant;
  }
  
  public function getParticipant()
  {
    return $this->participant;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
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


class_alias(TranscriptEntry::class, 'Google_Service_Meet_TranscriptEntry');
