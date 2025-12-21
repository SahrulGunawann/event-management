<?php


namespace Google\Service\Compute;

class AutoscalingPolicy extends \Google\Collection
{
  
  public const MODE_OFF = 'OFF';
  
  public const MODE_ON = 'ON';
  
  public const MODE_ONLY_SCALE_OUT = 'ONLY_SCALE_OUT';
  
  public const MODE_ONLY_UP = 'ONLY_UP';
  protected $collection_key = 'customMetricUtilizations';
  
  public $coolDownPeriodSec;
  protected $cpuUtilizationType = AutoscalingPolicyCpuUtilization::class;
  protected $cpuUtilizationDataType = '';
  protected $customMetricUtilizationsType = AutoscalingPolicyCustomMetricUtilization::class;
  protected $customMetricUtilizationsDataType = 'array';
  protected $loadBalancingUtilizationType = AutoscalingPolicyLoadBalancingUtilization::class;
  protected $loadBalancingUtilizationDataType = '';
  
  public $maxNumReplicas;
  
  public $minNumReplicas;
  
  public $mode;
  protected $scaleInControlType = AutoscalingPolicyScaleInControl::class;
  protected $scaleInControlDataType = '';
  protected $scalingSchedulesType = AutoscalingPolicyScalingSchedule::class;
  protected $scalingSchedulesDataType = 'map';

  
  public function setCoolDownPeriodSec($coolDownPeriodSec)
  {
    $this->coolDownPeriodSec = $coolDownPeriodSec;
  }
  
  public function getCoolDownPeriodSec()
  {
    return $this->coolDownPeriodSec;
  }
  
  public function setCpuUtilization(AutoscalingPolicyCpuUtilization $cpuUtilization)
  {
    $this->cpuUtilization = $cpuUtilization;
  }
  
  public function getCpuUtilization()
  {
    return $this->cpuUtilization;
  }
  
  public function setCustomMetricUtilizations($customMetricUtilizations)
  {
    $this->customMetricUtilizations = $customMetricUtilizations;
  }
  
  public function getCustomMetricUtilizations()
  {
    return $this->customMetricUtilizations;
  }
  
  public function setLoadBalancingUtilization(AutoscalingPolicyLoadBalancingUtilization $loadBalancingUtilization)
  {
    $this->loadBalancingUtilization = $loadBalancingUtilization;
  }
  
  public function getLoadBalancingUtilization()
  {
    return $this->loadBalancingUtilization;
  }
  
  public function setMaxNumReplicas($maxNumReplicas)
  {
    $this->maxNumReplicas = $maxNumReplicas;
  }
  
  public function getMaxNumReplicas()
  {
    return $this->maxNumReplicas;
  }
  
  public function setMinNumReplicas($minNumReplicas)
  {
    $this->minNumReplicas = $minNumReplicas;
  }
  
  public function getMinNumReplicas()
  {
    return $this->minNumReplicas;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setScaleInControl(AutoscalingPolicyScaleInControl $scaleInControl)
  {
    $this->scaleInControl = $scaleInControl;
  }
  
  public function getScaleInControl()
  {
    return $this->scaleInControl;
  }
  
  public function setScalingSchedules($scalingSchedules)
  {
    $this->scalingSchedules = $scalingSchedules;
  }
  
  public function getScalingSchedules()
  {
    return $this->scalingSchedules;
  }
}


class_alias(AutoscalingPolicy::class, 'Google_Service_Compute_AutoscalingPolicy');
