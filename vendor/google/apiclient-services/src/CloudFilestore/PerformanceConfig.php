<?php


namespace Google\Service\CloudFilestore;

class PerformanceConfig extends \Google\Model
{
  protected $fixedIopsType = FixedIOPS::class;
  protected $fixedIopsDataType = '';
  protected $iopsPerTbType = IOPSPerTB::class;
  protected $iopsPerTbDataType = '';

  
  public function setFixedIops(FixedIOPS $fixedIops)
  {
    $this->fixedIops = $fixedIops;
  }
  
  public function getFixedIops()
  {
    return $this->fixedIops;
  }
  
  public function setIopsPerTb(IOPSPerTB $iopsPerTb)
  {
    $this->iopsPerTb = $iopsPerTb;
  }
  
  public function getIopsPerTb()
  {
    return $this->iopsPerTb;
  }
}


class_alias(PerformanceConfig::class, 'Google_Service_CloudFilestore_PerformanceConfig');
