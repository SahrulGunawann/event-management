<?php


namespace Google\Service\Compute;

class InterconnectRemoteLocationPermittedConnections extends \Google\Model
{
  
  public $interconnectLocation;

  
  public function setInterconnectLocation($interconnectLocation)
  {
    $this->interconnectLocation = $interconnectLocation;
  }
  
  public function getInterconnectLocation()
  {
    return $this->interconnectLocation;
  }
}


class_alias(InterconnectRemoteLocationPermittedConnections::class, 'Google_Service_Compute_InterconnectRemoteLocationPermittedConnections');
