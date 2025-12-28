<?php


namespace Google\Service\Transcoder;

class AudioChannelInput extends \Google\Model
{
  
  public $channel;
  public $gainDb;
  
  public $key;
  
  public $track;

  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  public function setGainDb($gainDb)
  {
    $this->gainDb = $gainDb;
  }
  public function getGainDb()
  {
    return $this->gainDb;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setTrack($track)
  {
    $this->track = $track;
  }
  
  public function getTrack()
  {
    return $this->track;
  }
}


class_alias(AudioChannelInput::class, 'Google_Service_Transcoder_AudioChannelInput');
