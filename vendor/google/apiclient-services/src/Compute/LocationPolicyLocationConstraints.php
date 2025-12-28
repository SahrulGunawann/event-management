<?php


namespace Google\Service\Compute;

class LocationPolicyLocationConstraints extends \Google\Model
{
  
  public $maxCount;

  
  public function setMaxCount($maxCount)
  {
    $this->maxCount = $maxCount;
  }
  
  public function getMaxCount()
  {
    return $this->maxCount;
  }
}


class_alias(LocationPolicyLocationConstraints::class, 'Google_Service_Compute_LocationPolicyLocationConstraints');
