<?php


namespace Google\Service\Transcoder;

class TrackDefinition extends \Google\Collection
{
  protected $collection_key = 'languages';
  
  public $detectLanguages;
  
  public $detectedLanguages;
  
  public $inputTrack;
  
  public $languages;

  
  public function setDetectLanguages($detectLanguages)
  {
    $this->detectLanguages = $detectLanguages;
  }
  
  public function getDetectLanguages()
  {
    return $this->detectLanguages;
  }
  
  public function setDetectedLanguages($detectedLanguages)
  {
    $this->detectedLanguages = $detectedLanguages;
  }
  
  public function getDetectedLanguages()
  {
    return $this->detectedLanguages;
  }
  
  public function setInputTrack($inputTrack)
  {
    $this->inputTrack = $inputTrack;
  }
  
  public function getInputTrack()
  {
    return $this->inputTrack;
  }
  
  public function setLanguages($languages)
  {
    $this->languages = $languages;
  }
  
  public function getLanguages()
  {
    return $this->languages;
  }
}


class_alias(TrackDefinition::class, 'Google_Service_Transcoder_TrackDefinition');
