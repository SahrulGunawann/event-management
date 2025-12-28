<?php


namespace Google\Service\Compute;

class InstanceWithNamedPorts extends \Google\Collection
{
  
  public const STATUS_DEPROVISIONING = 'DEPROVISIONING';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_PROVISIONING = 'PROVISIONING';
  
  public const STATUS_REPAIRING = 'REPAIRING';
  
  public const STATUS_RUNNING = 'RUNNING';
  
  public const STATUS_STAGING = 'STAGING';
  
  public const STATUS_STOPPED = 'STOPPED';
  
  public const STATUS_STOPPING = 'STOPPING';
  
  public const STATUS_SUSPENDED = 'SUSPENDED';
  
  public const STATUS_SUSPENDING = 'SUSPENDING';
  
  public const STATUS_TERMINATED = 'TERMINATED';
  protected $collection_key = 'namedPorts';
  
  public $instance;
  protected $namedPortsType = NamedPort::class;
  protected $namedPortsDataType = 'array';
  
  public $status;

  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setNamedPorts($namedPorts)
  {
    $this->namedPorts = $namedPorts;
  }
  
  public function getNamedPorts()
  {
    return $this->namedPorts;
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


class_alias(InstanceWithNamedPorts::class, 'Google_Service_Compute_InstanceWithNamedPorts');
