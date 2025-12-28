<?php


namespace Google\Service\HangoutsChat;

class AttachedGif extends \Google\Model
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


class_alias(AttachedGif::class, 'Google_Service_HangoutsChat_AttachedGif');
