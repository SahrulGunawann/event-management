<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p2beta1WordInfo extends \Google\Model
{
  
  public $confidence;
  
  public $endTime;
  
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


class_alias(GoogleCloudVideointelligenceV1p2beta1WordInfo::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p2beta1WordInfo');
