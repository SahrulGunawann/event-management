<?php


namespace Google\Service\BeyondCorp;

class ApplicationEndpoint extends \Google\Model
{
  
  public $host;
  
  public $port;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
}


class_alias(ApplicationEndpoint::class, 'Google_Service_BeyondCorp_ApplicationEndpoint');
