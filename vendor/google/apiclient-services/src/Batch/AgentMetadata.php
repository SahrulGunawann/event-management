<?php


namespace Google\Service\Batch;

class AgentMetadata extends \Google\Model
{
  
  public $creationTime;
  
  public $creator;
  
  public $imageVersion;
  
  public $instance;
  
  public $instanceId;
  
  public $instancePreemptionNoticeReceived;
  
  public $machineType;
  
  public $osRelease;
  
  public $version;
  
  public $zone;

  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setImageVersion($imageVersion)
  {
    $this->imageVersion = $imageVersion;
  }
  
  public function getImageVersion()
  {
    return $this->imageVersion;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setInstancePreemptionNoticeReceived($instancePreemptionNoticeReceived)
  {
    $this->instancePreemptionNoticeReceived = $instancePreemptionNoticeReceived;
  }
  
  public function getInstancePreemptionNoticeReceived()
  {
    return $this->instancePreemptionNoticeReceived;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setOsRelease($osRelease)
  {
    $this->osRelease = $osRelease;
  }
  
  public function getOsRelease()
  {
    return $this->osRelease;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(AgentMetadata::class, 'Google_Service_Batch_AgentMetadata');
