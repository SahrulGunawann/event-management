<?php


namespace Google\Service\Transcoder;

class ElementaryStream extends \Google\Model
{
  protected $audioStreamType = AudioStream::class;
  protected $audioStreamDataType = '';
  
  public $key;
  protected $textStreamType = TextStream::class;
  protected $textStreamDataType = '';
  protected $videoStreamType = VideoStream::class;
  protected $videoStreamDataType = '';

  
  public function setAudioStream(AudioStream $audioStream)
  {
    $this->audioStream = $audioStream;
  }
  
  public function getAudioStream()
  {
    return $this->audioStream;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setTextStream(TextStream $textStream)
  {
    $this->textStream = $textStream;
  }
  
  public function getTextStream()
  {
    return $this->textStream;
  }
  
  public function setVideoStream(VideoStream $videoStream)
  {
    $this->videoStream = $videoStream;
  }
  
  public function getVideoStream()
  {
    return $this->videoStream;
  }
}


class_alias(ElementaryStream::class, 'Google_Service_Transcoder_ElementaryStream');
