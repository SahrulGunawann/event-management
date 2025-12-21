<?php


namespace Google\Service\MigrationCenterAPI;

class NetworkConnection extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_OPENING = 'OPENING';
  
  public const STATE_OPEN = 'OPEN';
  
  public const STATE_LISTEN = 'LISTEN';
  
  public const STATE_CLOSING = 'CLOSING';
  
  public const STATE_CLOSED = 'CLOSED';
  
  public $localIpAddress;
  
  public $localPort;
  
  public $pid;
  
  public $processName;
  
  public $protocol;
  
  public $remoteIpAddress;
  
  public $remotePort;
  
  public $state;

  
  public function setLocalIpAddress($localIpAddress)
  {
    $this->localIpAddress = $localIpAddress;
  }
  
  public function getLocalIpAddress()
  {
    return $this->localIpAddress;
  }
  
  public function setLocalPort($localPort)
  {
    $this->localPort = $localPort;
  }
  
  public function getLocalPort()
  {
    return $this->localPort;
  }
  
  public function setPid($pid)
  {
    $this->pid = $pid;
  }
  
  public function getPid()
  {
    return $this->pid;
  }
  
  public function setProcessName($processName)
  {
    $this->processName = $processName;
  }
  
  public function getProcessName()
  {
    return $this->processName;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setRemoteIpAddress($remoteIpAddress)
  {
    $this->remoteIpAddress = $remoteIpAddress;
  }
  
  public function getRemoteIpAddress()
  {
    return $this->remoteIpAddress;
  }
  
  public function setRemotePort($remotePort)
  {
    $this->remotePort = $remotePort;
  }
  
  public function getRemotePort()
  {
    return $this->remotePort;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(NetworkConnection::class, 'Google_Service_MigrationCenterAPI_NetworkConnection');
