<?php


namespace Google\Service\Eventarc;

class HttpEndpoint extends \Google\Model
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


class_alias(HttpEndpoint::class, 'Google_Service_Eventarc_HttpEndpoint');
