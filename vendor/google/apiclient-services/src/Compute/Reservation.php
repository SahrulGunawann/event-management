<?php


namespace Google\Service\Compute;

class Reservation extends \Google\Collection
{
  
  public const DEPLOYMENT_TYPE_DENSE = 'DENSE';
  public const DEPLOYMENT_TYPE_DEPLOYMENT_TYPE_UNSPECIFIED = 'DEPLOYMENT_TYPE_UNSPECIFIED';
  
  public const PROTECTION_TIER_CAPACITY_OPTIMIZED = 'CAPACITY_OPTIMIZED';
  
  public const PROTECTION_TIER_PROTECTION_TIER_UNSPECIFIED = 'PROTECTION_TIER_UNSPECIFIED';
  
  public const PROTECTION_TIER_STANDARD = 'STANDARD';
  
  public const SCHEDULING_TYPE_GROUPED = 'GROUPED';
  
  public const SCHEDULING_TYPE_GROUP_MAINTENANCE_TYPE_UNSPECIFIED = 'GROUP_MAINTENANCE_TYPE_UNSPECIFIED';
  
  public const SCHEDULING_TYPE_INDEPENDENT = 'INDEPENDENT';
  
  public const STATUS_CREATING = 'CREATING';
  
  public const STATUS_DELETING = 'DELETING';
  public const STATUS_INVALID = 'INVALID';
  
  public const STATUS_READY = 'READY';
  
  public const STATUS_UPDATING = 'UPDATING';
  protected $collection_key = 'linkedCommitments';
  protected $advancedDeploymentControlType = ReservationAdvancedDeploymentControl::class;
  protected $advancedDeploymentControlDataType = '';
  protected $aggregateReservationType = AllocationAggregateReservation::class;
  protected $aggregateReservationDataType = '';
  
  public $commitment;
  
  public $creationTimestamp;
  protected $deleteAfterDurationType = Duration::class;
  protected $deleteAfterDurationDataType = '';
  
  public $deleteAtTime;
  
  public $deploymentType;
  
  public $description;
  
  public $enableEmergentMaintenance;
  
  public $id;
  
  public $kind;
  
  public $linkedCommitments;
  
  public $name;
  
  public $protectionTier;
  protected $reservationSharingPolicyType = AllocationReservationSharingPolicy::class;
  protected $reservationSharingPolicyDataType = '';
  
  public $resourcePolicies;
  protected $resourceStatusType = AllocationResourceStatus::class;
  protected $resourceStatusDataType = '';
  
  public $satisfiesPzs;
  
  public $schedulingType;
  
  public $selfLink;
  protected $shareSettingsType = ShareSettings::class;
  protected $shareSettingsDataType = '';
  protected $specificReservationType = AllocationSpecificSKUReservation::class;
  protected $specificReservationDataType = '';
  
  public $specificReservationRequired;
  
  public $status;
  
  public $zone;

  
  public function setAdvancedDeploymentControl(ReservationAdvancedDeploymentControl $advancedDeploymentControl)
  {
    $this->advancedDeploymentControl = $advancedDeploymentControl;
  }
  
  public function getAdvancedDeploymentControl()
  {
    return $this->advancedDeploymentControl;
  }
  
  public function setAggregateReservation(AllocationAggregateReservation $aggregateReservation)
  {
    $this->aggregateReservation = $aggregateReservation;
  }
  
  public function getAggregateReservation()
  {
    return $this->aggregateReservation;
  }
  
  public function setCommitment($commitment)
  {
    $this->commitment = $commitment;
  }
  
  public function getCommitment()
  {
    return $this->commitment;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDeleteAfterDuration(Duration $deleteAfterDuration)
  {
    $this->deleteAfterDuration = $deleteAfterDuration;
  }
  
  public function getDeleteAfterDuration()
  {
    return $this->deleteAfterDuration;
  }
  
  public function setDeleteAtTime($deleteAtTime)
  {
    $this->deleteAtTime = $deleteAtTime;
  }
  
  public function getDeleteAtTime()
  {
    return $this->deleteAtTime;
  }
  
  public function setDeploymentType($deploymentType)
  {
    $this->deploymentType = $deploymentType;
  }
  
  public function getDeploymentType()
  {
    return $this->deploymentType;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnableEmergentMaintenance($enableEmergentMaintenance)
  {
    $this->enableEmergentMaintenance = $enableEmergentMaintenance;
  }
  
  public function getEnableEmergentMaintenance()
  {
    return $this->enableEmergentMaintenance;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLinkedCommitments($linkedCommitments)
  {
    $this->linkedCommitments = $linkedCommitments;
  }
  
  public function getLinkedCommitments()
  {
    return $this->linkedCommitments;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProtectionTier($protectionTier)
  {
    $this->protectionTier = $protectionTier;
  }
  
  public function getProtectionTier()
  {
    return $this->protectionTier;
  }
  
  public function setReservationSharingPolicy(AllocationReservationSharingPolicy $reservationSharingPolicy)
  {
    $this->reservationSharingPolicy = $reservationSharingPolicy;
  }
  
  public function getReservationSharingPolicy()
  {
    return $this->reservationSharingPolicy;
  }
  
  public function setResourcePolicies($resourcePolicies)
  {
    $this->resourcePolicies = $resourcePolicies;
  }
  
  public function getResourcePolicies()
  {
    return $this->resourcePolicies;
  }
  
  public function setResourceStatus(AllocationResourceStatus $resourceStatus)
  {
    $this->resourceStatus = $resourceStatus;
  }
  
  public function getResourceStatus()
  {
    return $this->resourceStatus;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSchedulingType($schedulingType)
  {
    $this->schedulingType = $schedulingType;
  }
  
  public function getSchedulingType()
  {
    return $this->schedulingType;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setShareSettings(ShareSettings $shareSettings)
  {
    $this->shareSettings = $shareSettings;
  }
  
  public function getShareSettings()
  {
    return $this->shareSettings;
  }
  
  public function setSpecificReservation(AllocationSpecificSKUReservation $specificReservation)
  {
    $this->specificReservation = $specificReservation;
  }
  
  public function getSpecificReservation()
  {
    return $this->specificReservation;
  }
  
  public function setSpecificReservationRequired($specificReservationRequired)
  {
    $this->specificReservationRequired = $specificReservationRequired;
  }
  
  public function getSpecificReservationRequired()
  {
    return $this->specificReservationRequired;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(Reservation::class, 'Google_Service_Compute_Reservation');
