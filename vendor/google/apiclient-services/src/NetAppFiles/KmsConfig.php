<?php


namespace Google\Service\NetAppFiles;

class KmsConfig extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_IN_USE = 'IN_USE';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_KEY_CHECK_PENDING = 'KEY_CHECK_PENDING';
  
  public const STATE_KEY_NOT_REACHABLE = 'KEY_NOT_REACHABLE';
  
  public const STATE_DISABLING = 'DISABLING';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_MIGRATING = 'MIGRATING';
  
  public $createTime;
  
  public $cryptoKeyName;
  
  public $description;
  
  public $instructions;
  
  public $labels;
  
  public $name;
  
  public $serviceAccount;
  
  public $state;
  
  public $stateDetails;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoKeyName($cryptoKeyName)
  {
    $this->cryptoKeyName = $cryptoKeyName;
  }
  
  public function getCryptoKeyName()
  {
    return $this->cryptoKeyName;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setInstructions($instructions)
  {
    $this->instructions = $instructions;
  }
  
  public function getInstructions()
  {
    return $this->instructions;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateDetails($stateDetails)
  {
    $this->stateDetails = $stateDetails;
  }
  
  public function getStateDetails()
  {
    return $this->stateDetails;
  }
}


class_alias(KmsConfig::class, 'Google_Service_NetAppFiles_KmsConfig');
