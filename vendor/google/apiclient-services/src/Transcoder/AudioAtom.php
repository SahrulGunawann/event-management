<?php


namespace Google\Service\Transcoder;

class AudioAtom extends \Google\Collection
{
  protected $collection_key = 'channels';
  protected $channelsType = AudioChannel::class;
  protected $channelsDataType = 'array';
  
  public $key;

  
  public function setChannels($channels)
  {
    $this->channels = $channels;
  }
  
  public function getChannels()
  {
    return $this->channels;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(AudioAtom::class, 'Google_Service_Transcoder_AudioAtom');
