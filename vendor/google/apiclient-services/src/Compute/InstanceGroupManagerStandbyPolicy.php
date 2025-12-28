<?php


namespace Google\Service\Compute;

class InstanceGroupManagerStandbyPolicy extends \Google\Model
{
  
  public const MODE_MANUAL = 'MANUAL';
  
  public const MODE_SCALE_OUT_POOL = 'SCALE_OUT_POOL';
  
  public $initialDelaySec;
  
  public $mode;

  
  public function setInitialDelaySec($initialDelaySec)
  {
    $this->initialDelaySec = $initialDelaySec;
  }
  
  public function getInitialDelaySec()
  {
    return $this->initialDelaySec;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(InstanceGroupManagerStandbyPolicy::class, 'Google_Service_Compute_InstanceGroupManagerStandbyPolicy');
