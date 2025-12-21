<?php


namespace Google\Service\Dataflow;

class GPUUsage extends \Google\Model
{
  
  public $timestamp;
  protected $utilizationType = GPUUtilization::class;
  protected $utilizationDataType = '';

  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  
  public function setUtilization(GPUUtilization $utilization)
  {
    $this->utilization = $utilization;
  }
  
  public function getUtilization()
  {
    return $this->utilization;
  }
}


class_alias(GPUUsage::class, 'Google_Service_Dataflow_GPUUsage');
