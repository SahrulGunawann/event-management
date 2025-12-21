<?php


namespace Google\Service\Transcoder;

class AudioMapping extends \Google\Model
{
  
  public $atomKey;
  
  public $gainDb;
  
  public $inputChannel;
  
  public $inputKey;
  
  public $inputTrack;
  
  public $outputChannel;

  
  public function setAtomKey($atomKey)
  {
    $this->atomKey = $atomKey;
  }
  
  public function getAtomKey()
  {
    return $this->atomKey;
  }
  public function setGainDb($gainDb)
  {
    $this->gainDb = $gainDb;
  }
  public function getGainDb()
  {
    return $this->gainDb;
  }
  
  public function setInputChannel($inputChannel)
  {
    $this->inputChannel = $inputChannel;
  }
  
  public function getInputChannel()
  {
    return $this->inputChannel;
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
  
  public function setOutputChannel($outputChannel)
  {
    $this->outputChannel = $outputChannel;
  }
  
  public function getOutputChannel()
  {
    return $this->outputChannel;
  }
}


class_alias(AudioMapping::class, 'Google_Service_Transcoder_AudioMapping');
