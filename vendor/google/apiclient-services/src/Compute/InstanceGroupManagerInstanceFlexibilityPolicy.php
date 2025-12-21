<?php


namespace Google\Service\Compute;

class InstanceGroupManagerInstanceFlexibilityPolicy extends \Google\Model
{
  protected $instanceSelectionsType = InstanceGroupManagerInstanceFlexibilityPolicyInstanceSelection::class;
  protected $instanceSelectionsDataType = 'map';

  
  public function setInstanceSelections($instanceSelections)
  {
    $this->instanceSelections = $instanceSelections;
  }
  
  public function getInstanceSelections()
  {
    return $this->instanceSelections;
  }
}


class_alias(InstanceGroupManagerInstanceFlexibilityPolicy::class, 'Google_Service_Compute_InstanceGroupManagerInstanceFlexibilityPolicy');
