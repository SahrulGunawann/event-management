<?php


namespace Google\Service\CloudRun;

class TCPSocketAction extends \Google\Model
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


class_alias(TCPSocketAction::class, 'Google_Service_CloudRun_TCPSocketAction');
