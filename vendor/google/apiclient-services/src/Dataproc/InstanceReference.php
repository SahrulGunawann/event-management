<?php


namespace Google\Service\Dataproc;

class InstanceReference extends \Google\Model
{
  
  public $instanceId;
  
  public $instanceName;
  
  public $publicEciesKey;
  
  public $publicKey;

  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setInstanceName($instanceName)
  {
    $this->instanceName = $instanceName;
  }
  
  public function getInstanceName()
  {
    return $this->instanceName;
  }
  
  public function setPublicEciesKey($publicEciesKey)
  {
    $this->publicEciesKey = $publicEciesKey;
  }
  
  public function getPublicEciesKey()
  {
    return $this->publicEciesKey;
  }
  
  public function setPublicKey($publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
}


class_alias(InstanceReference::class, 'Google_Service_Dataproc_InstanceReference');
