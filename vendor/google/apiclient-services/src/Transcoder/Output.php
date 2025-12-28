<?php


namespace Google\Service\Transcoder;

class Output extends \Google\Model
{
  
  public $uri;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(Output::class, 'Google_Service_Transcoder_Output');
