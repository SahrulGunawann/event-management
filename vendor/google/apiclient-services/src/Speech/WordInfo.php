<?php


namespace Google\Service\Speech;

class WordInfo extends \Google\Model
{
  
  public $confidence;
  
  public $endTime;
  
  public $speakerLabel;
  
  public $speakerTag;
  
  public $startTime;
  
  public $word;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setSpeakerLabel($speakerLabel)
  {
    $this->speakerLabel = $speakerLabel;
  }
  
  public function getSpeakerLabel()
  {
    return $this->speakerLabel;
  }
  
  public function setSpeakerTag($speakerTag)
  {
    $this->speakerTag = $speakerTag;
  }
  
  public function getSpeakerTag()
  {
    return $this->speakerTag;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setWord($word)
  {
    $this->word = $word;
  }
  
  public function getWord()
  {
    return $this->word;
  }
}


class_alias(WordInfo::class, 'Google_Service_Speech_WordInfo');
