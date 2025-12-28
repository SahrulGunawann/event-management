<?php


namespace Google\Service\Compute;

class NatIpInfoNatIpInfoMapping extends \Google\Model
{
  public const MODE_AUTO = 'AUTO';
  public const MODE_MANUAL = 'MANUAL';
  public const USAGE_IN_USE = 'IN_USE';
  public const USAGE_UNUSED = 'UNUSED';
  
  public $mode;
  
  public $natIp;
  
  public $usage;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setNatIp($natIp)
  {
    $this->natIp = $natIp;
  }
  
  public function getNatIp()
  {
    return $this->natIp;
  }
  
  public function setUsage($usage)
  {
    $this->usage = $usage;
  }
  
  public function getUsage()
  {
    return $this->usage;
  }
}


class_alias(NatIpInfoNatIpInfoMapping::class, 'Google_Service_Compute_NatIpInfoNatIpInfoMapping');
