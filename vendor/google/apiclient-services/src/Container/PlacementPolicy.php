<?php


namespace Google\Service\Container;

class PlacementPolicy extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_COMPACT = 'COMPACT';
  
  public $policyName;
  
  public $tpuTopology;
  
  public $type;

  
  public function setPolicyName($policyName)
  {
    $this->policyName = $policyName;
  }
  
  public function getPolicyName()
  {
    return $this->policyName;
  }
  
  public function setTpuTopology($tpuTopology)
  {
    $this->tpuTopology = $tpuTopology;
  }
  
  public function getTpuTopology()
  {
    return $this->tpuTopology;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(PlacementPolicy::class, 'Google_Service_Container_PlacementPolicy');
