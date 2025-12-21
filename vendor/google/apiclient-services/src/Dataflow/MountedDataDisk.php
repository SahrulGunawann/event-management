<?php


namespace Google\Service\Dataflow;

class MountedDataDisk extends \Google\Model
{
  
  public $dataDisk;

  
  public function setDataDisk($dataDisk)
  {
    $this->dataDisk = $dataDisk;
  }
  
  public function getDataDisk()
  {
    return $this->dataDisk;
  }
}


class_alias(MountedDataDisk::class, 'Google_Service_Dataflow_MountedDataDisk');
