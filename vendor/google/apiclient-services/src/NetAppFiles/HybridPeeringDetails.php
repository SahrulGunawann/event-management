<?php


namespace Google\Service\NetAppFiles;

class HybridPeeringDetails extends \Google\Model
{
  
  public $command;
  
  public $commandExpiryTime;
  
  public $passphrase;
  
  public $peerClusterName;
  
  public $peerSvmName;
  
  public $peerVolumeName;
  
  public $subnetIp;

  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setCommandExpiryTime($commandExpiryTime)
  {
    $this->commandExpiryTime = $commandExpiryTime;
  }
  
  public function getCommandExpiryTime()
  {
    return $this->commandExpiryTime;
  }
  
  public function setPassphrase($passphrase)
  {
    $this->passphrase = $passphrase;
  }
  
  public function getPassphrase()
  {
    return $this->passphrase;
  }
  
  public function setPeerClusterName($peerClusterName)
  {
    $this->peerClusterName = $peerClusterName;
  }
  
  public function getPeerClusterName()
  {
    return $this->peerClusterName;
  }
  
  public function setPeerSvmName($peerSvmName)
  {
    $this->peerSvmName = $peerSvmName;
  }
  
  public function getPeerSvmName()
  {
    return $this->peerSvmName;
  }
  
  public function setPeerVolumeName($peerVolumeName)
  {
    $this->peerVolumeName = $peerVolumeName;
  }
  
  public function getPeerVolumeName()
  {
    return $this->peerVolumeName;
  }
  
  public function setSubnetIp($subnetIp)
  {
    $this->subnetIp = $subnetIp;
  }
  
  public function getSubnetIp()
  {
    return $this->subnetIp;
  }
}


class_alias(HybridPeeringDetails::class, 'Google_Service_NetAppFiles_HybridPeeringDetails');
