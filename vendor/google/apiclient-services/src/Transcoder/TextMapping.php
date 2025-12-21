<?php


namespace Google\Service\Transcoder;

class TextMapping extends \Google\Model
{
  
  public $atomKey;
  
  public $inputKey;
  
  public $inputTrack;

  
  public function setAtomKey($atomKey)
  {
    $this->atomKey = $atomKey;
  }
  
  public function getAtomKey()
  {
    return $this->atomKey;
  }
  
  public function setInputKey($inputKey)
  {
    $this->inputKey = $inputKey;
  }
  
  public function getInputKey()
  {
    return $this->inputKey;
  }
  
  public function setInputTrack($inputTrack)
  {
    $this->inputTrack = $inputTrack;
  }
  
  public function getInputTrack()
  {
    return $this->inputTrack;
  }
}


class_alias(TextMapping::class, 'Google_Service_Transcoder_TextMapping');
