<?php


namespace Google\Service\Compute;

class PerInstanceConfig extends \Google\Model
{
  
  public const STATUS_APPLYING = 'APPLYING';
  
  public const STATUS_DELETING = 'DELETING';
  
  public const STATUS_EFFECTIVE = 'EFFECTIVE';
  
  public const STATUS_NONE = 'NONE';
  
  public const STATUS_UNAPPLIED = 'UNAPPLIED';
  
  public const STATUS_UNAPPLIED_DELETION = 'UNAPPLIED_DELETION';
  
  public $fingerprint;
  
  public $name;
  protected $preservedStateType = PreservedState::class;
  protected $preservedStateDataType = '';
  
  public $status;

  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreservedState(PreservedState $preservedState)
  {
    $this->preservedState = $preservedState;
  }
  
  public function getPreservedState()
  {
    return $this->preservedState;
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


class_alias(PerInstanceConfig::class, 'Google_Service_Compute_PerInstanceConfig');
