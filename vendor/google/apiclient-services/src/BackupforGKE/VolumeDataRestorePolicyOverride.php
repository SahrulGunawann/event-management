<?php


namespace Google\Service\BackupforGKE;

class VolumeDataRestorePolicyOverride extends \Google\Model
{
  
  public const POLICY_VOLUME_DATA_RESTORE_POLICY_UNSPECIFIED = 'VOLUME_DATA_RESTORE_POLICY_UNSPECIFIED';
  
  public const POLICY_RESTORE_VOLUME_DATA_FROM_BACKUP = 'RESTORE_VOLUME_DATA_FROM_BACKUP';
  
  public const POLICY_REUSE_VOLUME_HANDLE_FROM_BACKUP = 'REUSE_VOLUME_HANDLE_FROM_BACKUP';
  
  public const POLICY_NO_VOLUME_DATA_RESTORATION = 'NO_VOLUME_DATA_RESTORATION';
  
  public $policy;
  protected $selectedPvcsType = NamespacedNames::class;
  protected $selectedPvcsDataType = '';

  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setSelectedPvcs(NamespacedNames $selectedPvcs)
  {
    $this->selectedPvcs = $selectedPvcs;
  }
  
  public function getSelectedPvcs()
  {
    return $this->selectedPvcs;
  }
}


class_alias(VolumeDataRestorePolicyOverride::class, 'Google_Service_BackupforGKE_VolumeDataRestorePolicyOverride');
