<?php


namespace Google\Service\Speech;

class RecognitionAudio extends \Google\Model
{
  
  public $content;
  
  public $uri;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(RecognitionAudio::class, 'Google_Service_Speech_RecognitionAudio');
