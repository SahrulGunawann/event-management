<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummaryAssetAggregateStats extends \Google\Model
{
  protected $coreCountHistogramType = ReportSummaryHistogramChartData::class;
  protected $coreCountHistogramDataType = '';
  protected $memoryBytesHistogramType = ReportSummaryHistogramChartData::class;
  protected $memoryBytesHistogramDataType = '';
  protected $memoryUtilizationChartType = ReportSummaryUtilizationChartData::class;
  protected $memoryUtilizationChartDataType = '';
  protected $operatingSystemType = ReportSummaryChartData::class;
  protected $operatingSystemDataType = '';
  protected $softwareInstancesType = ReportSummaryChartData::class;
  protected $softwareInstancesDataType = '';
  protected $storageBytesHistogramType = ReportSummaryHistogramChartData::class;
  protected $storageBytesHistogramDataType = '';
  protected $storageUtilizationChartType = ReportSummaryUtilizationChartData::class;
  protected $storageUtilizationChartDataType = '';
  
  public $totalAssets;
  
  public $totalCores;
  
  public $totalMemoryBytes;
  
  public $totalStorageBytes;

  
  public function setCoreCountHistogram(ReportSummaryHistogramChartData $coreCountHistogram)
  {
    $this->coreCountHistogram = $coreCountHistogram;
  }
  
  public function getCoreCountHistogram()
  {
    return $this->coreCountHistogram;
  }
  
  public function setMemoryBytesHistogram(ReportSummaryHistogramChartData $memoryBytesHistogram)
  {
    $this->memoryBytesHistogram = $memoryBytesHistogram;
  }
  
  public function getMemoryBytesHistogram()
  {
    return $this->memoryBytesHistogram;
  }
  
  public function setMemoryUtilizationChart(ReportSummaryUtilizationChartData $memoryUtilizationChart)
  {
    $this->memoryUtilizationChart = $memoryUtilizationChart;
  }
  
  public function getMemoryUtilizationChart()
  {
    return $this->memoryUtilizationChart;
  }
  
  public function setOperatingSystem(ReportSummaryChartData $operatingSystem)
  {
    $this->operatingSystem = $operatingSystem;
  }
  
  public function getOperatingSystem()
  {
    return $this->operatingSystem;
  }
  
  public function setSoftwareInstances(ReportSummaryChartData $softwareInstances)
  {
    $this->softwareInstances = $softwareInstances;
  }
  
  public function getSoftwareInstances()
  {
    return $this->softwareInstances;
  }
  
  public function setStorageBytesHistogram(ReportSummaryHistogramChartData $storageBytesHistogram)
  {
    $this->storageBytesHistogram = $storageBytesHistogram;
  }
  
  public function getStorageBytesHistogram()
  {
    return $this->storageBytesHistogram;
  }
  
  public function setStorageUtilizationChart(ReportSummaryUtilizationChartData $storageUtilizationChart)
  {
    $this->storageUtilizationChart = $storageUtilizationChart;
  }
  
  public function getStorageUtilizationChart()
  {
    return $this->storageUtilizationChart;
  }
  
  public function setTotalAssets($totalAssets)
  {
    $this->totalAssets = $totalAssets;
  }
  
  public function getTotalAssets()
  {
    return $this->totalAssets;
  }
  
  public function setTotalCores($totalCores)
  {
    $this->totalCores = $totalCores;
  }
  
  public function getTotalCores()
  {
    return $this->totalCores;
  }
  
  public function setTotalMemoryBytes($totalMemoryBytes)
  {
    $this->totalMemoryBytes = $totalMemoryBytes;
  }
  
  public function getTotalMemoryBytes()
  {
    return $this->totalMemoryBytes;
  }
  
  public function setTotalStorageBytes($totalStorageBytes)
  {
    $this->totalStorageBytes = $totalStorageBytes;
  }
  
  public function getTotalStorageBytes()
  {
    return $this->totalStorageBytes;
  }
}


class_alias(ReportSummaryAssetAggregateStats::class, 'Google_Service_MigrationCenterAPI_ReportSummaryAssetAggregateStats');
