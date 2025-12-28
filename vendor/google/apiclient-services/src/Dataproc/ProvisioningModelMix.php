<?php


namespace Google\Service\Dataproc;

class ProvisioningModelMix extends \Google\Model
{
  
  public $standardCapacityBase;
  
  public $standardCapacityPercentAboveBase;

  
  public function setStandardCapacityBase($standardCapacityBase)
  {
    $this->standardCapacityBase = $standardCapacityBase;
  }
  
  public function getStandardCapacityBase()
  {
    return $this->standardCapacityBase;
  }
  
  public function setStandardCapacityPercentAboveBase($standardCapacityPercentAboveBase)
  {
    $this->standardCapacityPercentAboveBase = $standardCapacityPercentAboveBase;
  }
  
  public function getStandardCapacityPercentAboveBase()
  {
    return $this->standardCapacityPercentAboveBase;
  }
}


class_alias(ProvisioningModelMix::class, 'Google_Service_Dataproc_ProvisioningModelMix');
