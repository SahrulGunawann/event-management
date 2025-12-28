<?php


namespace Google\Service\Transcoder;

class TextInput extends \Google\Model
{
  
  public $key;
  
  public $track;

  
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


class_alias(TextInput::class, 'Google_Service_Transcoder_TextInput');
