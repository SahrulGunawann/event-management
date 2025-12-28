<?php


namespace Google\Service\Compute;

class InstanceGroupManagerStatusStatefulPerInstanceConfigs extends \Google\Model
{
  
  public $allEffective;

  
  public function setAllEffective($allEffective)
  {
    $this->allEffective = $allEffective;
  }
  
  public function getAllEffective()
  {
    return $this->allEffective;
  }
}


class_alias(InstanceGroupManagerStatusStatefulPerInstanceConfigs::class, 'Google_Service_Compute_InstanceGroupManagerStatusStatefulPerInstanceConfigs');
