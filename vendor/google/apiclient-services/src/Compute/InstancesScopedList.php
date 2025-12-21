<?php


namespace Google\Service\Compute;

class InstancesScopedList extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = Instance::class;
  protected $instancesDataType = 'array';
  protected $warningType = InstancesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setWarning(InstancesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(InstancesScopedList::class, 'Google_Service_Compute_InstancesScopedList');
