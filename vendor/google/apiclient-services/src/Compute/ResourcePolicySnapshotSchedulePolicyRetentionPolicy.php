<?php


namespace Google\Service\Compute;

class ResourcePolicySnapshotSchedulePolicyRetentionPolicy extends \Google\Model
{
  public const ON_SOURCE_DISK_DELETE_APPLY_RETENTION_POLICY = 'APPLY_RETENTION_POLICY';
  public const ON_SOURCE_DISK_DELETE_KEEP_AUTO_SNAPSHOTS = 'KEEP_AUTO_SNAPSHOTS';
  public const ON_SOURCE_DISK_DELETE_UNSPECIFIED_ON_SOURCE_DISK_DELETE = 'UNSPECIFIED_ON_SOURCE_DISK_DELETE';
  
  public $maxRetentionDays;
  
  public $onSourceDiskDelete;

  
  public function setMaxRetentionDays($maxRetentionDays)
  {
    $this->maxRetentionDays = $maxRetentionDays;
  }
  
  public function getMaxRetentionDays()
  {
    return $this->maxRetentionDays;
  }
  
  public function setOnSourceDiskDelete($onSourceDiskDelete)
  {
    $this->onSourceDiskDelete = $onSourceDiskDelete;
  }
  
  public function getOnSourceDiskDelete()
  {
    return $this->onSourceDiskDelete;
  }
}


class_alias(ResourcePolicySnapshotSchedulePolicyRetentionPolicy::class, 'Google_Service_Compute_ResourcePolicySnapshotSchedulePolicyRetentionPolicy');
