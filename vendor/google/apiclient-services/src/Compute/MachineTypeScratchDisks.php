<?php


namespace Google\Service\Compute;

class MachineTypeScratchDisks extends \Google\Model
{
  
  public $diskGb;

  
  public function setDiskGb($diskGb)
  {
    $this->diskGb = $diskGb;
  }
  
  public function getDiskGb()
  {
    return $this->diskGb;
  }
}


class_alias(MachineTypeScratchDisks::class, 'Google_Service_Compute_MachineTypeScratchDisks');
