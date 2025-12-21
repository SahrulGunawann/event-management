<?php


namespace Google\Service\Compute;

class FutureReservationStatusLastKnownGoodState extends \Google\Model
{
  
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
  
  public $description;
  protected $existingMatchingUsageInfoType = FutureReservationStatusExistingMatchingUsageInfo::class;
  protected $existingMatchingUsageInfoDataType = '';
  protected $futureReservationSpecsType = FutureReservationStatusLastKnownGoodStateFutureReservationSpecs::class;
  protected $futureReservationSpecsDataType = '';
  
  public $lockTime;
  
  public $namePrefix;
  
  public $procurementStatus;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExistingMatchingUsageInfo(FutureReservationStatusExistingMatchingUsageInfo $existingMatchingUsageInfo)
  {
    $this->existingMatchingUsageInfo = $existingMatchingUsageInfo;
  }
  
  public function getExistingMatchingUsageInfo()
  {
    return $this->existingMatchingUsageInfo;
  }
  
  public function setFutureReservationSpecs(FutureReservationStatusLastKnownGoodStateFutureReservationSpecs $futureReservationSpecs)
  {
    $this->futureReservationSpecs = $futureReservationSpecs;
  }
  
  public function getFutureReservationSpecs()
  {
    return $this->futureReservationSpecs;
  }
  
  public function setLockTime($lockTime)
  {
    $this->lockTime = $lockTime;
  }
  
  public function getLockTime()
  {
    return $this->lockTime;
  }
  
  public function setNamePrefix($namePrefix)
  {
    $this->namePrefix = $namePrefix;
  }
  
  public function getNamePrefix()
  {
    return $this->namePrefix;
  }
  
  public function setProcurementStatus($procurementStatus)
  {
    $this->procurementStatus = $procurementStatus;
  }
  
  public function getProcurementStatus()
  {
    return $this->procurementStatus;
  }
}


class_alias(FutureReservationStatusLastKnownGoodState::class, 'Google_Service_Compute_FutureReservationStatusLastKnownGoodState');
