<?php


namespace Google\Service\Compute;

class FutureReservationStatus extends \Google\Collection
{
  
  public const AMENDMENT_STATUS_AMENDMENT_APPROVED = 'AMENDMENT_APPROVED';
  
  public const AMENDMENT_STATUS_AMENDMENT_DECLINED = 'AMENDMENT_DECLINED';
  
  public const AMENDMENT_STATUS_AMENDMENT_IN_REVIEW = 'AMENDMENT_IN_REVIEW';
  public const AMENDMENT_STATUS_AMENDMENT_STATUS_UNSPECIFIED = 'AMENDMENT_STATUS_UNSPECIFIED';
  
  public const PROCUREMENT_STATUS_APPROVED = 'APPROVED';
  
  public const PROCUREMENT_STATUS_CANCELLED = 'CANCELLED';
  
  public const PROCUREMENT_STATUS_COMMITTED = 'COMMITTED';
  
  public const PROCUREMENT_STATUS_DECLINED = 'DECLINED';
  
  public const PROCUREMENT_STATUS_DRAFTING = 'DRAFTING';
  
  public const PROCUREMENT_STATUS_FAILED = 'FAILED';
  
  public const PROCUREMENT_STATUS_FAILED_PARTIALLY_FULFILLED = 'FAILED_PARTIALLY_FULFILLED';
  
  public const PROCUREMENT_STATUS_FULFILLED = 'FULFILLED';
  
  public const PROCUREMENT_STATUS_PENDING_AMENDMENT_APPROVAL = 'PENDING_AMENDMENT_APPROVAL';
  
  public const PROCUREMENT_STATUS_PENDING_APPROVAL = 'PENDING_APPROVAL';
  public const PROCUREMENT_STATUS_PROCUREMENT_STATUS_UNSPECIFIED = 'PROCUREMENT_STATUS_UNSPECIFIED';
  
  public const PROCUREMENT_STATUS_PROCURING = 'PROCURING';
  
  public const PROCUREMENT_STATUS_PROVISIONING = 'PROVISIONING';
  protected $collection_key = 'autoCreatedReservations';
  
  public $amendmentStatus;
  
  public $autoCreatedReservations;
  protected $existingMatchingUsageInfoType = FutureReservationStatusExistingMatchingUsageInfo::class;
  protected $existingMatchingUsageInfoDataType = '';
  
  public $fulfilledCount;
  protected $lastKnownGoodStateType = FutureReservationStatusLastKnownGoodState::class;
  protected $lastKnownGoodStateDataType = '';
  
  public $lockTime;
  
  public $procurementStatus;
  protected $specificSkuPropertiesType = FutureReservationStatusSpecificSKUProperties::class;
  protected $specificSkuPropertiesDataType = '';

  
  public function setAmendmentStatus($amendmentStatus)
  {
    $this->amendmentStatus = $amendmentStatus;
  }
  
  public function getAmendmentStatus()
  {
    return $this->amendmentStatus;
  }
  
  public function setAutoCreatedReservations($autoCreatedReservations)
  {
    $this->autoCreatedReservations = $autoCreatedReservations;
  }
  
  public function getAutoCreatedReservations()
  {
    return $this->autoCreatedReservations;
  }
  
  public function setExistingMatchingUsageInfo(FutureReservationStatusExistingMatchingUsageInfo $existingMatchingUsageInfo)
  {
    $this->existingMatchingUsageInfo = $existingMatchingUsageInfo;
  }
  
  public function getExistingMatchingUsageInfo()
  {
    return $this->existingMatchingUsageInfo;
  }
  
  public function setFulfilledCount($fulfilledCount)
  {
    $this->fulfilledCount = $fulfilledCount;
  }
  
  public function getFulfilledCount()
  {
    return $this->fulfilledCount;
  }
  
  public function setLastKnownGoodState(FutureReservationStatusLastKnownGoodState $lastKnownGoodState)
  {
    $this->lastKnownGoodState = $lastKnownGoodState;
  }
  
  public function getLastKnownGoodState()
  {
    return $this->lastKnownGoodState;
  }
  
  public function setLockTime($lockTime)
  {
    $this->lockTime = $lockTime;
  }
  
  public function getLockTime()
  {
    return $this->lockTime;
  }
  
  public function setProcurementStatus($procurementStatus)
  {
    $this->procurementStatus = $procurementStatus;
  }
  
  public function getProcurementStatus()
  {
    return $this->procurementStatus;
  }
  
  public function setSpecificSkuProperties(FutureReservationStatusSpecificSKUProperties $specificSkuProperties)
  {
    $this->specificSkuProperties = $specificSkuProperties;
  }
  
  public function getSpecificSkuProperties()
  {
    return $this->specificSkuProperties;
  }
}


class_alias(FutureReservationStatus::class, 'Google_Service_Compute_FutureReservationStatus');
