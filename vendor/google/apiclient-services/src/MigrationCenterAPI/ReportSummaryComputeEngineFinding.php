<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummaryComputeEngineFinding extends \Google\Collection
{
  protected $collection_key = 'machineSeriesAllocations';
  
  public $allocatedAssetCount;
  
  public $allocatedDiskTypes;
  
  public $allocatedRegions;
  protected $machineSeriesAllocationsType = ReportSummaryMachineSeriesAllocation::class;
  protected $machineSeriesAllocationsDataType = 'array';

  
  public function setAllocatedAssetCount($allocatedAssetCount)
  {
    $this->allocatedAssetCount = $allocatedAssetCount;
  }
  
  public function getAllocatedAssetCount()
  {
    return $this->allocatedAssetCount;
  }
  
  public function setAllocatedDiskTypes($allocatedDiskTypes)
  {
    $this->allocatedDiskTypes = $allocatedDiskTypes;
  }
  
  public function getAllocatedDiskTypes()
  {
    return $this->allocatedDiskTypes;
  }
  
  public function setAllocatedRegions($allocatedRegions)
  {
    $this->allocatedRegions = $allocatedRegions;
  }
  
  public function getAllocatedRegions()
  {
    return $this->allocatedRegions;
  }
  
  public function setMachineSeriesAllocations($machineSeriesAllocations)
  {
    $this->machineSeriesAllocations = $machineSeriesAllocations;
  }
  
  public function getMachineSeriesAllocations()
  {
    return $this->machineSeriesAllocations;
  }
}


class_alias(ReportSummaryComputeEngineFinding::class, 'Google_Service_MigrationCenterAPI_ReportSummaryComputeEngineFinding');
