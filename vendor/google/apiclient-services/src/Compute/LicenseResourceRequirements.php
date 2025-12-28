<?php


namespace Google\Service\Compute;

class LicenseResourceRequirements extends \Google\Model
{
  
  public $minGuestCpuCount;
  
  public $minMemoryMb;

  
  public function setMinGuestCpuCount($minGuestCpuCount)
  {
    $this->minGuestCpuCount = $minGuestCpuCount;
  }
  
  public function getMinGuestCpuCount()
  {
    return $this->minGuestCpuCount;
  }
  
  public function setMinMemoryMb($minMemoryMb)
  {
    $this->minMemoryMb = $minMemoryMb;
  }
  
  public function getMinMemoryMb()
  {
    return $this->minMemoryMb;
  }
}


class_alias(LicenseResourceRequirements::class, 'Google_Service_Compute_LicenseResourceRequirements');
