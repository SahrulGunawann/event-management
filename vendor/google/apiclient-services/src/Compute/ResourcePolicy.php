<?php


namespace Google\Service\Compute;

class ResourcePolicy extends \Google\Model
{
  
  public const STATUS_CREATING = 'CREATING';
  
  public const STATUS_DELETING = 'DELETING';
  
  public const STATUS_EXPIRED = 'EXPIRED';
  public const STATUS_INVALID = 'INVALID';
  
  public const STATUS_READY = 'READY';
  
  public $creationTimestamp;
  
  public $description;
  protected $diskConsistencyGroupPolicyType = ResourcePolicyDiskConsistencyGroupPolicy::class;
  protected $diskConsistencyGroupPolicyDataType = '';
  protected $groupPlacementPolicyType = ResourcePolicyGroupPlacementPolicy::class;
  protected $groupPlacementPolicyDataType = '';
  
  public $id;
  protected $instanceSchedulePolicyType = ResourcePolicyInstanceSchedulePolicy::class;
  protected $instanceSchedulePolicyDataType = '';
  
  public $kind;
  
  public $name;
  
  public $region;
  protected $resourceStatusType = ResourcePolicyResourceStatus::class;
  protected $resourceStatusDataType = '';
  
  public $selfLink;
  protected $snapshotSchedulePolicyType = ResourcePolicySnapshotSchedulePolicy::class;
  protected $snapshotSchedulePolicyDataType = '';
  
  public $status;
  protected $workloadPolicyType = ResourcePolicyWorkloadPolicy::class;
  protected $workloadPolicyDataType = '';

  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDiskConsistencyGroupPolicy(ResourcePolicyDiskConsistencyGroupPolicy $diskConsistencyGroupPolicy)
  {
    $this->diskConsistencyGroupPolicy = $diskConsistencyGroupPolicy;
  }
  
  public function getDiskConsistencyGroupPolicy()
  {
    return $this->diskConsistencyGroupPolicy;
  }
  
  public function setGroupPlacementPolicy(ResourcePolicyGroupPlacementPolicy $groupPlacementPolicy)
  {
    $this->groupPlacementPolicy = $groupPlacementPolicy;
  }
  
  public function getGroupPlacementPolicy()
  {
    return $this->groupPlacementPolicy;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstanceSchedulePolicy(ResourcePolicyInstanceSchedulePolicy $instanceSchedulePolicy)
  {
    $this->instanceSchedulePolicy = $instanceSchedulePolicy;
  }
  
  public function getInstanceSchedulePolicy()
  {
    return $this->instanceSchedulePolicy;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setResourceStatus(ResourcePolicyResourceStatus $resourceStatus)
  {
    $this->resourceStatus = $resourceStatus;
  }
  
  public function getResourceStatus()
  {
    return $this->resourceStatus;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSnapshotSchedulePolicy(ResourcePolicySnapshotSchedulePolicy $snapshotSchedulePolicy)
  {
    $this->snapshotSchedulePolicy = $snapshotSchedulePolicy;
  }
  
  public function getSnapshotSchedulePolicy()
  {
    return $this->snapshotSchedulePolicy;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setWorkloadPolicy(ResourcePolicyWorkloadPolicy $workloadPolicy)
  {
    $this->workloadPolicy = $workloadPolicy;
  }
  
  public function getWorkloadPolicy()
  {
    return $this->workloadPolicy;
  }
}


class_alias(ResourcePolicy::class, 'Google_Service_Compute_ResourcePolicy');
