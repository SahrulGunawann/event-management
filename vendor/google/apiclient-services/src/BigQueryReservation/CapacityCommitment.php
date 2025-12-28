<?php


namespace Google\Service\BigQueryReservation;

class CapacityCommitment extends \Google\Model
{
  
  public const EDITION_EDITION_UNSPECIFIED = 'EDITION_UNSPECIFIED';
  
  public const EDITION_STANDARD = 'STANDARD';
  
  public const EDITION_ENTERPRISE = 'ENTERPRISE';
  
  public const EDITION_ENTERPRISE_PLUS = 'ENTERPRISE_PLUS';
  
  public const PLAN_COMMITMENT_PLAN_UNSPECIFIED = 'COMMITMENT_PLAN_UNSPECIFIED';
  
  public const PLAN_FLEX = 'FLEX';
  
  public const PLAN_FLEX_FLAT_RATE = 'FLEX_FLAT_RATE';
  
  public const PLAN_TRIAL = 'TRIAL';
  
  public const PLAN_MONTHLY = 'MONTHLY';
  
  public const PLAN_MONTHLY_FLAT_RATE = 'MONTHLY_FLAT_RATE';
  
  public const PLAN_ANNUAL = 'ANNUAL';
  
  public const PLAN_ANNUAL_FLAT_RATE = 'ANNUAL_FLAT_RATE';
  
  public const PLAN_THREE_YEAR = 'THREE_YEAR';
  
  public const PLAN_NONE = 'NONE';
  
  public const RENEWAL_PLAN_COMMITMENT_PLAN_UNSPECIFIED = 'COMMITMENT_PLAN_UNSPECIFIED';
  
  public const RENEWAL_PLAN_FLEX = 'FLEX';
  
  public const RENEWAL_PLAN_FLEX_FLAT_RATE = 'FLEX_FLAT_RATE';
  
  public const RENEWAL_PLAN_TRIAL = 'TRIAL';
  
  public const RENEWAL_PLAN_MONTHLY = 'MONTHLY';
  
  public const RENEWAL_PLAN_MONTHLY_FLAT_RATE = 'MONTHLY_FLAT_RATE';
  
  public const RENEWAL_PLAN_ANNUAL = 'ANNUAL';
  
  public const RENEWAL_PLAN_ANNUAL_FLAT_RATE = 'ANNUAL_FLAT_RATE';
  
  public const RENEWAL_PLAN_THREE_YEAR = 'THREE_YEAR';
  
  public const RENEWAL_PLAN_NONE = 'NONE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_FAILED = 'FAILED';
  
  public $commitmentEndTime;
  
  public $commitmentStartTime;
  
  public $edition;
  protected $failureStatusType = Status::class;
  protected $failureStatusDataType = '';
  
  public $isFlatRate;
  
  public $multiRegionAuxiliary;
  
  public $name;
  
  public $plan;
  
  public $renewalPlan;
  
  public $slotCount;
  
  public $state;

  
  public function setCommitmentEndTime($commitmentEndTime)
  {
    $this->commitmentEndTime = $commitmentEndTime;
  }
  
  public function getCommitmentEndTime()
  {
    return $this->commitmentEndTime;
  }
  
  public function setCommitmentStartTime($commitmentStartTime)
  {
    $this->commitmentStartTime = $commitmentStartTime;
  }
  
  public function getCommitmentStartTime()
  {
    return $this->commitmentStartTime;
  }
  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
  
  public function setFailureStatus(Status $failureStatus)
  {
    $this->failureStatus = $failureStatus;
  }
  
  public function getFailureStatus()
  {
    return $this->failureStatus;
  }
  
  public function setIsFlatRate($isFlatRate)
  {
    $this->isFlatRate = $isFlatRate;
  }
  
  public function getIsFlatRate()
  {
    return $this->isFlatRate;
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
  
  public function setPlan($plan)
  {
    $this->plan = $plan;
  }
  
  public function getPlan()
  {
    return $this->plan;
  }
  
  public function setRenewalPlan($renewalPlan)
  {
    $this->renewalPlan = $renewalPlan;
  }
  
  public function getRenewalPlan()
  {
    return $this->renewalPlan;
  }
  
  public function setSlotCount($slotCount)
  {
    $this->slotCount = $slotCount;
  }
  
  public function getSlotCount()
  {
    return $this->slotCount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(CapacityCommitment::class, 'Google_Service_BigQueryReservation_CapacityCommitment');
