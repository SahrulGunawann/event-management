<?php


namespace Google\Service\Compute;

class InstanceGroupsScopedList extends \Google\Collection
{
  protected $collection_key = 'instanceGroups';
  protected $instanceGroupsType = InstanceGroup::class;
  protected $instanceGroupsDataType = 'array';
  protected $warningType = InstanceGroupsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setInstanceGroups($instanceGroups)
  {
    $this->instanceGroups = $instanceGroups;
  }
  
  public function getInstanceGroups()
  {
    return $this->instanceGroups;
  }
  
  public function setWarning(InstanceGroupsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(InstanceGroupsScopedList::class, 'Google_Service_Compute_InstanceGroupsScopedList');
