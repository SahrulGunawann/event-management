<?php


namespace Google\Service\Compute;

class InstanceGroupManagersScopedList extends \Google\Collection
{
  protected $collection_key = 'instanceGroupManagers';
  protected $instanceGroupManagersType = InstanceGroupManager::class;
  protected $instanceGroupManagersDataType = 'array';
  protected $warningType = InstanceGroupManagersScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setInstanceGroupManagers($instanceGroupManagers)
  {
    $this->instanceGroupManagers = $instanceGroupManagers;
  }
  
  public function getInstanceGroupManagers()
  {
    return $this->instanceGroupManagers;
  }
  
  public function setWarning(InstanceGroupManagersScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(InstanceGroupManagersScopedList::class, 'Google_Service_Compute_InstanceGroupManagersScopedList');
