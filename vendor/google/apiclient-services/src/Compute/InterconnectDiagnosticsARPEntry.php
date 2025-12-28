<?php


namespace Google\Service\Compute;

class InterconnectDiagnosticsARPEntry extends \Google\Model
{
  
  public $ipAddress;
  
  public $macAddress;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setMacAddress($macAddress)
  {
    $this->macAddress = $macAddress;
  }
  
  public function getMacAddress()
  {
    return $this->macAddress;
  }
}


class_alias(InterconnectDiagnosticsARPEntry::class, 'Google_Service_Compute_InterconnectDiagnosticsARPEntry');
