<?php


namespace Google\Service\Compute;

class TargetInstancesScopedList extends \Google\Collection
{
  protected $collection_key = 'targetInstances';
  protected $targetInstancesType = TargetInstance::class;
  protected $targetInstancesDataType = 'array';
  protected $warningType = TargetInstancesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setTargetInstances($targetInstances)
  {
    $this->targetInstances = $targetInstances;
  }
  
  public function getTargetInstances()
  {
    return $this->targetInstances;
  }
  
  public function setWarning(TargetInstancesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(TargetInstancesScopedList::class, 'Google_Service_Compute_TargetInstancesScopedList');
