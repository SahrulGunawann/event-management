<?php


namespace Google\Service\Networkconnectivity;

class HubStatusEntry extends \Google\Model
{
  
  public $count;
  
  public $groupBy;
  protected $pscPropagationStatusType = PscPropagationStatus::class;
  protected $pscPropagationStatusDataType = '';

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setGroupBy($groupBy)
  {
    $this->groupBy = $groupBy;
  }
  
  public function getGroupBy()
  {
    return $this->groupBy;
  }
  
  public function setPscPropagationStatus(PscPropagationStatus $pscPropagationStatus)
  {
    $this->pscPropagationStatus = $pscPropagationStatus;
  }
  
  public function getPscPropagationStatus()
  {
    return $this->pscPropagationStatus;
  }
}


class_alias(HubStatusEntry::class, 'Google_Service_Networkconnectivity_HubStatusEntry');
