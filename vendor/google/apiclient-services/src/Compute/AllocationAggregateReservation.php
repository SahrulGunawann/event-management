<?php


namespace Google\Service\Compute;

class AllocationAggregateReservation extends \Google\Collection
{
  public const VM_FAMILY_VM_FAMILY_CLOUD_TPU_DEVICE_CT3 = 'VM_FAMILY_CLOUD_TPU_DEVICE_CT3';
  public const VM_FAMILY_VM_FAMILY_CLOUD_TPU_LITE_DEVICE_CT5L = 'VM_FAMILY_CLOUD_TPU_LITE_DEVICE_CT5L';
  public const VM_FAMILY_VM_FAMILY_CLOUD_TPU_LITE_POD_SLICE_CT5LP = 'VM_FAMILY_CLOUD_TPU_LITE_POD_SLICE_CT5LP';
  public const VM_FAMILY_VM_FAMILY_CLOUD_TPU_LITE_POD_SLICE_CT6E = 'VM_FAMILY_CLOUD_TPU_LITE_POD_SLICE_CT6E';
  public const VM_FAMILY_VM_FAMILY_CLOUD_TPU_POD_SLICE_CT3P = 'VM_FAMILY_CLOUD_TPU_POD_SLICE_CT3P';
  public const VM_FAMILY_VM_FAMILY_CLOUD_TPU_POD_SLICE_CT4P = 'VM_FAMILY_CLOUD_TPU_POD_SLICE_CT4P';
  public const VM_FAMILY_VM_FAMILY_CLOUD_TPU_POD_SLICE_CT5P = 'VM_FAMILY_CLOUD_TPU_POD_SLICE_CT5P';
  public const VM_FAMILY_VM_FAMILY_CLOUD_TPU_POD_SLICE_TPU7X = 'VM_FAMILY_CLOUD_TPU_POD_SLICE_TPU7X';
  
  public const WORKLOAD_TYPE_BATCH = 'BATCH';
  
  public const WORKLOAD_TYPE_SERVING = 'SERVING';
  public const WORKLOAD_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  protected $collection_key = 'reservedResources';
  protected $inUseResourcesType = AllocationAggregateReservationReservedResourceInfo::class;
  protected $inUseResourcesDataType = 'array';
  protected $reservedResourcesType = AllocationAggregateReservationReservedResourceInfo::class;
  protected $reservedResourcesDataType = 'array';
  
  public $vmFamily;
  
  public $workloadType;

  
  public function setInUseResources($inUseResources)
  {
    $this->inUseResources = $inUseResources;
  }
  
  public function getInUseResources()
  {
    return $this->inUseResources;
  }
  
  public function setReservedResources($reservedResources)
  {
    $this->reservedResources = $reservedResources;
  }
  
  public function getReservedResources()
  {
    return $this->reservedResources;
  }
  
  public function setVmFamily($vmFamily)
  {
    $this->vmFamily = $vmFamily;
  }
  
  public function getVmFamily()
  {
    return $this->vmFamily;
  }
  
  public function setWorkloadType($workloadType)
  {
    $this->workloadType = $workloadType;
  }
  
  public function getWorkloadType()
  {
    return $this->workloadType;
  }
}


class_alias(AllocationAggregateReservation::class, 'Google_Service_Compute_AllocationAggregateReservation');
