<?php


namespace Google\Service\CloudAlloyDBAdmin;

class CpuUtilization extends \Google\Model
{
  
  public $utilizationTarget;

  
  public function setUtilizationTarget($utilizationTarget)
  {
    $this->utilizationTarget = $utilizationTarget;
  }
  
  public function getUtilizationTarget()
  {
    return $this->utilizationTarget;
  }
}


class_alias(CpuUtilization::class, 'Google_Service_CloudAlloyDBAdmin_CpuUtilization');
