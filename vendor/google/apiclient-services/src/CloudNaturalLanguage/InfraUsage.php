<?php


namespace Google\Service\CloudNaturalLanguage;

class InfraUsage extends \Google\Collection
{
  protected $collection_key = 'tpuMetrics';
  protected $cpuMetricsType = CpuMetric::class;
  protected $cpuMetricsDataType = 'array';
  protected $diskMetricsType = DiskMetric::class;
  protected $diskMetricsDataType = 'array';
  protected $gpuMetricsType = GpuMetric::class;
  protected $gpuMetricsDataType = 'array';
  protected $ramMetricsType = RamMetric::class;
  protected $ramMetricsDataType = 'array';
  protected $tpuMetricsType = TpuMetric::class;
  protected $tpuMetricsDataType = 'array';

  
  public function setCpuMetrics($cpuMetrics)
  {
    $this->cpuMetrics = $cpuMetrics;
  }
  
  public function getCpuMetrics()
  {
    return $this->cpuMetrics;
  }
  
  public function setDiskMetrics($diskMetrics)
  {
    $this->diskMetrics = $diskMetrics;
  }
  
  public function getDiskMetrics()
  {
    return $this->diskMetrics;
  }
  
  public function setGpuMetrics($gpuMetrics)
  {
    $this->gpuMetrics = $gpuMetrics;
  }
  
  public function getGpuMetrics()
  {
    return $this->gpuMetrics;
  }
  
  public function setRamMetrics($ramMetrics)
  {
    $this->ramMetrics = $ramMetrics;
  }
  
  public function getRamMetrics()
  {
    return $this->ramMetrics;
  }
  
  public function setTpuMetrics($tpuMetrics)
  {
    $this->tpuMetrics = $tpuMetrics;
  }
  
  public function getTpuMetrics()
  {
    return $this->tpuMetrics;
  }
}


class_alias(InfraUsage::class, 'Google_Service_CloudNaturalLanguage_InfraUsage');
