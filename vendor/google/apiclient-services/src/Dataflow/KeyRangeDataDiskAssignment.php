<?php


namespace Google\Service\Dataflow;

class KeyRangeDataDiskAssignment extends \Google\Model
{
  
  public $dataDisk;
  
  public $end;
  
  public $start;

  
  public function setDataDisk($dataDisk)
  {
    $this->dataDisk = $dataDisk;
  }
  
  public function getDataDisk()
  {
    return $this->dataDisk;
  }
  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(KeyRangeDataDiskAssignment::class, 'Google_Service_Dataflow_KeyRangeDataDiskAssignment');
