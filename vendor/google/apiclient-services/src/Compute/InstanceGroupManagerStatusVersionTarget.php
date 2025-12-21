<?php


namespace Google\Service\Compute;

class InstanceGroupManagerStatusVersionTarget extends \Google\Model
{
  
  public $isReached;

  
  public function setIsReached($isReached)
  {
    $this->isReached = $isReached;
  }
  
  public function getIsReached()
  {
    return $this->isReached;
  }
}


class_alias(InstanceGroupManagerStatusVersionTarget::class, 'Google_Service_Compute_InstanceGroupManagerStatusVersionTarget');
