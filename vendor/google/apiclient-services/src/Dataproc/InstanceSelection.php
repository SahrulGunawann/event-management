<?php


namespace Google\Service\Dataproc;

class InstanceSelection extends \Google\Collection
{
  protected $collection_key = 'machineTypes';
  
  public $machineTypes;
  
  public $rank;

  
  public function setMachineTypes($machineTypes)
  {
    $this->machineTypes = $machineTypes;
  }
  
  public function getMachineTypes()
  {
    return $this->machineTypes;
  }
  
  public function setRank($rank)
  {
    $this->rank = $rank;
  }
  
  public function getRank()
  {
    return $this->rank;
  }
}


class_alias(InstanceSelection::class, 'Google_Service_Dataproc_InstanceSelection');
