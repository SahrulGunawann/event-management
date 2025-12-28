<?php


namespace Google\Service\Networkconnectivity;

class RouterApplianceInstance extends \Google\Model
{
  
  public $ipAddress;
  
  public $virtualMachine;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setVirtualMachine($virtualMachine)
  {
    $this->virtualMachine = $virtualMachine;
  }
  
  public function getVirtualMachine()
  {
    return $this->virtualMachine;
  }
}


class_alias(RouterApplianceInstance::class, 'Google_Service_Networkconnectivity_RouterApplianceInstance');
