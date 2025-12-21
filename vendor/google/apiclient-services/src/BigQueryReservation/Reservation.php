<?php


namespace Google\Service\BigQueryReservation;

class Reservation extends \Google\Model
{
  
  public const EDITION_EDITION_UNSPECIFIED = 'EDITION_UNSPECIFIED';
  
  public const EDITION_STANDARD = 'STANDARD';
  
  public const EDITION_ENTERPRISE = 'ENTERPRISE';
  
  public const EDITION_ENTERPRISE_PLUS = 'ENTERPRISE_PLUS';
  
  public const SCALING_MODE_SCALING_MODE_UNSPECIFIED = 'SCALING_MODE_UNSPECIFIED';
  
  public const SCALING_MODE_AUTOSCALE_ONLY = 'AUTOSCALE_ONLY';
  
  public const SCALING_MODE_IDLE_SLOTS_ONLY = 'IDLE_SLOTS_ONLY';
  
  public const SCALING_MODE_ALL_SLOTS = 'ALL_SLOTS';
  protected $autoscaleType = Autoscale::class;
  protected $autoscaleDataType = '';
  
  public $concurrency;
  
  public $creationTime;
  
  public $edition;
  
  public $ignoreIdleSlots;
  
  public $labels;
  
  public $maxSlots;
  
  public $multiRegionAuxiliary;
  
  public $name;
  
  public $originalPrimaryLocation;
  
  public $primaryLocation;
  protected $replicationStatusType = ReplicationStatus::class;
  protected $replicationStatusDataType = '';
  
  public $reservationGroup;
  
  public $scalingMode;
  protected $schedulingPolicyType = SchedulingPolicy::class;
  protected $schedulingPolicyDataType = '';
  
  public $secondaryLocation;
  
  public $slotCapacity;
  
  public $updateTime;

  
  public function setAutoscale(Autoscale $autoscale)
  {
    $this->autoscale = $autoscale;
  }
  
  public function getAutoscale()
  {
    return $this->autoscale;
  }
  
  public function setConcurrency($concurrency)
  {
    $this->concurrency = $concurrency;
  }
  
  public function getConcurrency()
  {
    return $this->concurrency;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
  
  public function setIgnoreIdleSlots($ignoreIdleSlots)
  {
    $this->ignoreIdleSlots = $ignoreIdleSlots;
  }
  
  public function getIgnoreIdleSlots()
  {
    return $this->ignoreIdleSlots;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMaxSlots($maxSlots)
  {
    $this->maxSlots = $maxSlots;
  }
  
  public function getMaxSlots()
  {
    return $this->maxSlots;
  }
  
  public function setMultiRegionAuxiliary($multiRegionAuxiliary)
  {
    $this->multiRegionAuxiliary = $multiRegionAuxiliary;
  }
  
  public function getMultiRegionAuxiliary()
  {
    return $this->multiRegionAuxiliary;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOriginalPrimaryLocation($originalPrimaryLocation)
  {
    $this->originalPrimaryLocation = $originalPrimaryLocation;
  }
  
  public function getOriginalPrimaryLocation()
  {
    return $this->originalPrimaryLocation;
  }
  
  public function setPrimaryLocation($primaryLocation)
  {
    $this->primaryLocation = $primaryLocation;
  }
  
  public function getPrimaryLocation()
  {
    return $this->primaryLocation;
  }
  
  public function setReplicationStatus(ReplicationStatus $replicationStatus)
  {
    $this->replicationStatus = $replicationStatus;
  }
  
  public function getReplicationStatus()
  {
    return $this->replicationStatus;
  }
  
  public function setReservationGroup($reservationGroup)
  {
    $this->reservationGroup = $reservationGroup;
  }
  
  public function getReservationGroup()
  {
    return $this->reservationGroup;
  }
  
  public function setScalingMode($scalingMode)
  {
    $this->scalingMode = $scalingMode;
  }
  
  public function getScalingMode()
  {
    return $this->scalingMode;
  }
  
  public function setSchedulingPolicy(SchedulingPolicy $schedulingPolicy)
  {
    $this->schedulingPolicy = $schedulingPolicy;
  }
  
  public function getSchedulingPolicy()
  {
    return $this->schedulingPolicy;
  }
  
  public function setSecondaryLocation($secondaryLocation)
  {
    $this->secondaryLocation = $secondaryLocation;
  }
  
  public function getSecondaryLocation()
  {
    return $this->secondaryLocation;
  }
  
  public function setSlotCapacity($slotCapacity)
  {
    $this->slotCapacity = $slotCapacity;
  }
  
  public function getSlotCapacity()
  {
    return $this->slotCapacity;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Reservation::class, 'Google_Service_BigQueryReservation_Reservation');
