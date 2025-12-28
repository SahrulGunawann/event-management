<?php


namespace Google\Service\CloudAlloyDBAdmin;

class PscAutoConnectionConfig extends \Google\Model
{
  
  public $consumerNetwork;
  
  public $consumerNetworkStatus;
  
  public $consumerProject;
  
  public $ipAddress;
  
  public $status;

  
  public function setConsumerNetwork($consumerNetwork)
  {
    $this->consumerNetwork = $consumerNetwork;
  }
  
  public function getConsumerNetwork()
  {
    return $this->consumerNetwork;
  }
  
  public function setConsumerNetworkStatus($consumerNetworkStatus)
  {
    $this->consumerNetworkStatus = $consumerNetworkStatus;
  }
  
  public function getConsumerNetworkStatus()
  {
    return $this->consumerNetworkStatus;
  }
  
  public function setConsumerProject($consumerProject)
  {
    $this->consumerProject = $consumerProject;
  }
  
  public function getConsumerProject()
  {
    return $this->consumerProject;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PscAutoConnectionConfig::class, 'Google_Service_CloudAlloyDBAdmin_PscAutoConnectionConfig');
