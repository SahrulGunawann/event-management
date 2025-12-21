<?php


namespace Google\Service\Compute;

class AllocationResourceStatus extends \Google\Model
{
  protected $healthInfoType = AllocationResourceStatusHealthInfo::class;
  protected $healthInfoDataType = '';
  
  public $reservationBlockCount;
  protected $reservationMaintenanceType = GroupMaintenanceInfo::class;
  protected $reservationMaintenanceDataType = '';
  protected $specificSkuAllocationType = AllocationResourceStatusSpecificSKUAllocation::class;
  protected $specificSkuAllocationDataType = '';

  
  public function setHealthInfo(AllocationResourceStatusHealthInfo $healthInfo)
  {
    $this->healthInfo = $healthInfo;
  }
  
  public function getHealthInfo()
  {
    return $this->healthInfo;
  }
  
  public function setReservationBlockCount($reservationBlockCount)
  {
    $this->reservationBlockCount = $reservationBlockCount;
  }
  
  public function getReservationBlockCount()
  {
    return $this->reservationBlockCount;
  }
  
  public function setReservationMaintenance(GroupMaintenanceInfo $reservationMaintenance)
  {
    $this->reservationMaintenance = $reservationMaintenance;
  }
  
  public function getReservationMaintenance()
  {
    return $this->reservationMaintenance;
  }
  
  public function setSpecificSkuAllocation(AllocationResourceStatusSpecificSKUAllocation $specificSkuAllocation)
  {
    $this->specificSkuAllocation = $specificSkuAllocation;
  }
  
  public function getSpecificSkuAllocation()
  {
    return $this->specificSkuAllocation;
  }
}


class_alias(AllocationResourceStatus::class, 'Google_Service_Compute_AllocationResourceStatus');
