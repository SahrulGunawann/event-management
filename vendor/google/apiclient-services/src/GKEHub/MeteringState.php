<?php


namespace Google\Service\GKEHub;

class MeteringState extends \Google\Model
{
  
  public $lastMeasurementTime;
  
  public $preciseLastMeasuredClusterVcpuCapacity;

  
  public function setLastMeasurementTime($lastMeasurementTime)
  {
    $this->lastMeasurementTime = $lastMeasurementTime;
  }
  
  public function getLastMeasurementTime()
  {
    return $this->lastMeasurementTime;
  }
  
  public function setPreciseLastMeasuredClusterVcpuCapacity($preciseLastMeasuredClusterVcpuCapacity)
  {
    $this->preciseLastMeasuredClusterVcpuCapacity = $preciseLastMeasuredClusterVcpuCapacity;
  }
  
  public function getPreciseLastMeasuredClusterVcpuCapacity()
  {
    return $this->preciseLastMeasuredClusterVcpuCapacity;
  }
}


class_alias(MeteringState::class, 'Google_Service_GKEHub_MeteringState');
