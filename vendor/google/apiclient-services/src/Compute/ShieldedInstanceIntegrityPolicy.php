<?php


namespace Google\Service\Compute;

class ShieldedInstanceIntegrityPolicy extends \Google\Model
{
  
  public $updateAutoLearnPolicy;

  
  public function setUpdateAutoLearnPolicy($updateAutoLearnPolicy)
  {
    $this->updateAutoLearnPolicy = $updateAutoLearnPolicy;
  }
  
  public function getUpdateAutoLearnPolicy()
  {
    return $this->updateAutoLearnPolicy;
  }
}


class_alias(ShieldedInstanceIntegrityPolicy::class, 'Google_Service_Compute_ShieldedInstanceIntegrityPolicy');
