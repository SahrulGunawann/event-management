<?php


namespace Google\Service\Compute;

class FutureReservation extends \Google\Model
{
  
  public const DEPLOYMENT_TYPE_DENSE = 'DENSE';
  public const DEPLOYMENT_TYPE_DEPLOYMENT_TYPE_UNSPECIFIED = 'DEPLOYMENT_TYPE_UNSPECIFIED';
  
  public const PLANNING_STATUS_DRAFT = 'DRAFT';
  public const PLANNING_STATUS_PLANNING_STATUS_UNSPECIFIED = 'PLANNING_STATUS_UNSPECIFIED';
  
  public const PLANNING_STATUS_SUBMITTED = 'SUBMITTED';
  
  public const RESERVATION_MODE_CALENDAR = 'CALENDAR';
  
  public const RESERVATION_MODE_DEFAULT = 'DEFAULT';
  public const RESERVATION_MODE_RESERVATION_MODE_UNSPECIFIED = 'RESERVATION_MODE_UNSPECIFIED';
  
  public const SCHEDULING_TYPE_GROUPED = 'GROUPED';
  
  public const SCHEDULING_TYPE_GROUP_MAINTENANCE_TYPE_UNSPECIFIED = 'GROUP_MAINTENANCE_TYPE_UNSPECIFIED';
  
  public const SCHEDULING_TYPE_INDEPENDENT = 'INDEPENDENT';
  protected $aggregateReservationType = AllocationAggregateReservation::class;
  protected $aggregateReservationDataType = '';
  
  public $autoCreatedReservationsDeleteTime;
  protected $autoCreatedReservationsDurationType = Duration::class;
  protected $autoCreatedReservationsDurationDataType = '';
  
  public $autoDeleteAutoCreatedReservations;
  protected $commitmentInfoType = FutureReservationCommitmentInfo::class;
  protected $commitmentInfoDataType = '';
  
  public $creationTimestamp;
  
  public $deploymentType;
  
  public $description;
  
  public $enableEmergentMaintenance;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $namePrefix;
  
  public $planningStatus;
  
  public $reservationMode;
  
  public $reservationName;
  
  public $schedulingType;
  
  public $selfLink;
  
  public $selfLinkWithId;
  protected $shareSettingsType = ShareSettings::class;
  protected $shareSettingsDataType = '';
  
  public $specificReservationRequired;
  protected $specificSkuPropertiesType = FutureReservationSpecificSKUProperties::class;
  protected $specificSkuPropertiesDataType = '';
  protected $statusType = FutureReservationStatus::class;
  protected $statusDataType = '';
  protected $timeWindowType = FutureReservationTimeWindow::class;
  protected $timeWindowDataType = '';
  
  public $zone;

  
  public function setAggregateReservation(AllocationAggregateReservation $aggregateReservation)
  {
    $this->aggregateReservation = $aggregateReservation;
  }
  
  public function getAggregateReservation()
  {
    return $this->aggregateReservation;
  }
  
  public function setAutoCreatedReservationsDeleteTime($autoCreatedReservationsDeleteTime)
  {
    $this->autoCreatedReservationsDeleteTime = $autoCreatedReservationsDeleteTime;
  }
  
  public function getAutoCreatedReservationsDeleteTime()
  {
    return $this->autoCreatedReservationsDeleteTime;
  }
  
  public function setAutoCreatedReservationsDuration(Duration $autoCreatedReservationsDuration)
  {
    $this->autoCreatedReservationsDuration = $autoCreatedReservationsDuration;
  }
  
  public function getAutoCreatedReservationsDuration()
  {
    return $this->autoCreatedReservationsDuration;
  }
  
  public function setAutoDeleteAutoCreatedReservations($autoDeleteAutoCreatedReservations)
  {
    $this->autoDeleteAutoCreatedReservations = $autoDeleteAutoCreatedReservations;
  }
  
  public function getAutoDeleteAutoCreatedReservations()
  {
    return $this->autoDeleteAutoCreatedReservations;
  }
  
  public function setCommitmentInfo(FutureReservationCommitmentInfo $commitmentInfo)
  {
    $this->commitmentInfo = $commitmentInfo;
  }
  
  public function getCommitmentInfo()
  {
    return $this->commitmentInfo;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNamePrefix($namePrefix)
  {
    $this->namePrefix = $namePrefix;
  }
  
  public function getNamePrefix()
  {
    return $this->namePrefix;
  }
  
  public function setPlanningStatus($planningStatus)
  {
    $this->planningStatus = $planningStatus;
  }
  
  public function getPlanningStatus()
  {
    return $this->planningStatus;
  }
  
  public function setReservationMode($reservationMode)
  {
    $this->reservationMode = $reservationMode;
  }
  
  public function getReservationMode()
  {
    return $this->reservationMode;
  }
  
  public function setReservationName($reservationName)
  {
    $this->reservationName = $reservationName;
  }
  
  public function getReservationName()
  {
    return $this->reservationName;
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
  
  public function setSelfLinkWithId($selfLinkWithId)
  {
    $this->selfLinkWithId = $selfLinkWithId;
  }
  
  public function getSelfLinkWithId()
  {
    return $this->selfLinkWithId;
  }
  
  public function setShareSettings(ShareSettings $shareSettings)
  {
    $this->shareSettings = $shareSettings;
  }
  
  public function getShareSettings()
  {
    return $this->shareSettings;
  }
  
  public function setSpecificReservationRequired($specificReservationRequired)
  {
    $this->specificReservationRequired = $specificReservationRequired;
  }
  
  public function getSpecificReservationRequired()
  {
    return $this->specificReservationRequired;
  }
  
  public function setSpecificSkuProperties(FutureReservationSpecificSKUProperties $specificSkuProperties)
  {
    $this->specificSkuProperties = $specificSkuProperties;
  }
  
  public function getSpecificSkuProperties()
  {
    return $this->specificSkuProperties;
  }
  
  public function setStatus(FutureReservationStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTimeWindow(FutureReservationTimeWindow $timeWindow)
  {
    $this->timeWindow = $timeWindow;
  }
  
  public function getTimeWindow()
  {
    return $this->timeWindow;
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


class_alias(FutureReservation::class, 'Google_Service_Compute_FutureReservation');
