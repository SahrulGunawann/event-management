<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2TCPSocketAction extends \Google\Model
{
  
  public $port;

  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
}


class_alias(GoogleCloudRunV2TCPSocketAction::class, 'Google_Service_CloudRun_GoogleCloudRunV2TCPSocketAction');
