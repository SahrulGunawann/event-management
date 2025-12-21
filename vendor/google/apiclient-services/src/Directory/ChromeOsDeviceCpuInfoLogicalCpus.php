<?php


namespace Google\Service\Directory;

class ChromeOsDeviceCpuInfoLogicalCpus extends \Google\Collection
{
  protected $collection_key = 'cStates';
  protected $cStatesType = ChromeOsDeviceCpuInfoLogicalCpusCStates::class;
  protected $cStatesDataType = 'array';
  
  public $currentScalingFrequencyKhz;
  
  public $idleDuration;
  
  public $maxScalingFrequencyKhz;

  
  public function setCStates($cStates)
  {
    $this->cStates = $cStates;
  }
  
  public function getCStates()
  {
    return $this->cStates;
  }
  
  public function setCurrentScalingFrequencyKhz($currentScalingFrequencyKhz)
  {
    $this->currentScalingFrequencyKhz = $currentScalingFrequencyKhz;
  }
  
  public function getCurrentScalingFrequencyKhz()
  {
    return $this->currentScalingFrequencyKhz;
  }
  
  public function setIdleDuration($idleDuration)
  {
    $this->idleDuration = $idleDuration;
  }
  
  public function getIdleDuration()
  {
    return $this->idleDuration;
  }
  
  public function setMaxScalingFrequencyKhz($maxScalingFrequencyKhz)
  {
    $this->maxScalingFrequencyKhz = $maxScalingFrequencyKhz;
  }
  
  public function getMaxScalingFrequencyKhz()
  {
    return $this->maxScalingFrequencyKhz;
  }
}


class_alias(ChromeOsDeviceCpuInfoLogicalCpus::class, 'Google_Service_Directory_ChromeOsDeviceCpuInfoLogicalCpus');
