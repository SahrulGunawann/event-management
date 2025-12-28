<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummaryMachineSeriesAllocation extends \Google\Model
{
  
  public $allocatedAssetCount;
  protected $machineSeriesType = MachineSeries::class;
  protected $machineSeriesDataType = '';

  
  public function setAllocatedAssetCount($allocatedAssetCount)
  {
    $this->allocatedAssetCount = $allocatedAssetCount;
  }
  
  public function getAllocatedAssetCount()
  {
    return $this->allocatedAssetCount;
  }
  
  public function setMachineSeries(MachineSeries $machineSeries)
  {
    $this->machineSeries = $machineSeries;
  }
  
  public function getMachineSeries()
  {
    return $this->machineSeries;
  }
}


class_alias(ReportSummaryMachineSeriesAllocation::class, 'Google_Service_MigrationCenterAPI_ReportSummaryMachineSeriesAllocation');
