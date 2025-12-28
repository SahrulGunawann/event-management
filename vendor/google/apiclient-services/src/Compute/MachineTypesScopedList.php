<?php


namespace Google\Service\Compute;

class MachineTypesScopedList extends \Google\Collection
{
  protected $collection_key = 'machineTypes';
  protected $machineTypesType = MachineType::class;
  protected $machineTypesDataType = 'array';
  protected $warningType = MachineTypesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setMachineTypes($machineTypes)
  {
    $this->machineTypes = $machineTypes;
  }
  
  public function getMachineTypes()
  {
    return $this->machineTypes;
  }
  
  public function setWarning(MachineTypesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(MachineTypesScopedList::class, 'Google_Service_Compute_MachineTypesScopedList');
