<?php


namespace Google\Service\FirebaseAppHosting;

class Redirect extends \Google\Model
{
  
  public $status;
  
  public $uri;

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(Redirect::class, 'Google_Service_FirebaseAppHosting_Redirect');
