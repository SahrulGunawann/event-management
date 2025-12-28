<?php


namespace Google\Service\Dataflow;

class DataDiskAssignment extends \Google\Collection
{
  protected $collection_key = 'dataDisks';
  
  public $dataDisks;
  
  public $vmInstance;

  
  public function setDataDisks($dataDisks)
  {
    $this->dataDisks = $dataDisks;
  }
  
  public function getDataDisks()
  {
    return $this->dataDisks;
  }
  
  public function setVmInstance($vmInstance)
  {
    $this->vmInstance = $vmInstance;
  }
  
  public function getVmInstance()
  {
    return $this->vmInstance;
  }
}


class_alias(DataDiskAssignment::class, 'Google_Service_Dataflow_DataDiskAssignment');
