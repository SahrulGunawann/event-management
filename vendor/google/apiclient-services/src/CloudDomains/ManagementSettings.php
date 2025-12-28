<?php


namespace Google\Service\CloudDomains;

class ManagementSettings extends \Google\Model
{
  
  public const EFFECTIVE_TRANSFER_LOCK_STATE_TRANSFER_LOCK_STATE_UNSPECIFIED = 'TRANSFER_LOCK_STATE_UNSPECIFIED';
  
  public const EFFECTIVE_TRANSFER_LOCK_STATE_UNLOCKED = 'UNLOCKED';
  
  public const EFFECTIVE_TRANSFER_LOCK_STATE_LOCKED = 'LOCKED';
  
  public const PREFERRED_RENEWAL_METHOD_RENEWAL_METHOD_UNSPECIFIED = 'RENEWAL_METHOD_UNSPECIFIED';
  
  public const PREFERRED_RENEWAL_METHOD_AUTOMATIC_RENEWAL = 'AUTOMATIC_RENEWAL';
  
  public const PREFERRED_RENEWAL_METHOD_MANUAL_RENEWAL = 'MANUAL_RENEWAL';
  
  public const PREFERRED_RENEWAL_METHOD_RENEWAL_DISABLED = 'RENEWAL_DISABLED';
  
  public const RENEWAL_METHOD_RENEWAL_METHOD_UNSPECIFIED = 'RENEWAL_METHOD_UNSPECIFIED';
  
  public const RENEWAL_METHOD_AUTOMATIC_RENEWAL = 'AUTOMATIC_RENEWAL';
  
  public const RENEWAL_METHOD_MANUAL_RENEWAL = 'MANUAL_RENEWAL';
  
  public const RENEWAL_METHOD_RENEWAL_DISABLED = 'RENEWAL_DISABLED';
  
  public const TRANSFER_LOCK_STATE_TRANSFER_LOCK_STATE_UNSPECIFIED = 'TRANSFER_LOCK_STATE_UNSPECIFIED';
  
  public const TRANSFER_LOCK_STATE_UNLOCKED = 'UNLOCKED';
  
  public const TRANSFER_LOCK_STATE_LOCKED = 'LOCKED';
  
  public $effectiveTransferLockState;
  
  public $preferredRenewalMethod;
  
  public $renewalMethod;
  
  public $transferLockState;

  
  public function setEffectiveTransferLockState($effectiveTransferLockState)
  {
    $this->effectiveTransferLockState = $effectiveTransferLockState;
  }
  
  public function getEffectiveTransferLockState()
  {
    return $this->effectiveTransferLockState;
  }
  
  public function setPreferredRenewalMethod($preferredRenewalMethod)
  {
    $this->preferredRenewalMethod = $preferredRenewalMethod;
  }
  
  public function getPreferredRenewalMethod()
  {
    return $this->preferredRenewalMethod;
  }
  
  public function setRenewalMethod($renewalMethod)
  {
    $this->renewalMethod = $renewalMethod;
  }
  
  public function getRenewalMethod()
  {
    return $this->renewalMethod;
  }
  
  public function setTransferLockState($transferLockState)
  {
    $this->transferLockState = $transferLockState;
  }
  
  public function getTransferLockState()
  {
    return $this->transferLockState;
  }
}


class_alias(ManagementSettings::class, 'Google_Service_CloudDomains_ManagementSettings');
