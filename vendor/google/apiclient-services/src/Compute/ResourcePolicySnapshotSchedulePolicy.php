<?php


namespace Google\Service\Compute;

class ResourcePolicySnapshotSchedulePolicy extends \Google\Model
{
  protected $retentionPolicyType = ResourcePolicySnapshotSchedulePolicyRetentionPolicy::class;
  protected $retentionPolicyDataType = '';
  protected $scheduleType = ResourcePolicySnapshotSchedulePolicySchedule::class;
  protected $scheduleDataType = '';
  protected $snapshotPropertiesType = ResourcePolicySnapshotSchedulePolicySnapshotProperties::class;
  protected $snapshotPropertiesDataType = '';

  
  public function setRetentionPolicy(ResourcePolicySnapshotSchedulePolicyRetentionPolicy $retentionPolicy)
  {
    $this->retentionPolicy = $retentionPolicy;
  }
  
  public function getRetentionPolicy()
  {
    return $this->retentionPolicy;
  }
  
  public function setSchedule(ResourcePolicySnapshotSchedulePolicySchedule $schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
  
  public function setSnapshotProperties(ResourcePolicySnapshotSchedulePolicySnapshotProperties $snapshotProperties)
  {
    $this->snapshotProperties = $snapshotProperties;
  }
  
  public function getSnapshotProperties()
  {
    return $this->snapshotProperties;
  }
}


class_alias(ResourcePolicySnapshotSchedulePolicy::class, 'Google_Service_Compute_ResourcePolicySnapshotSchedulePolicy');
