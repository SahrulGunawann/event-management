<?php


namespace Google\Service\Datastream;

class PrivateConnectivity extends \Google\Model
{
  
  public $privateConnection;

  
  public function setPrivateConnection($privateConnection)
  {
    $this->privateConnection = $privateConnection;
  }
  
  public function getPrivateConnection()
  {
    return $this->privateConnection;
  }
}


class_alias(PrivateConnectivity::class, 'Google_Service_Datastream_PrivateConnectivity');
