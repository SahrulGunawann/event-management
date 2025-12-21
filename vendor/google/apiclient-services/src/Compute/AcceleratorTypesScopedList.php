<?php


namespace Google\Service\Compute;

class AcceleratorTypesScopedList extends \Google\Collection
{
  protected $collection_key = 'acceleratorTypes';
  protected $acceleratorTypesType = AcceleratorType::class;
  protected $acceleratorTypesDataType = 'array';
  protected $warningType = AcceleratorTypesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setAcceleratorTypes($acceleratorTypes)
  {
    $this->acceleratorTypes = $acceleratorTypes;
  }
  
  public function getAcceleratorTypes()
  {
    return $this->acceleratorTypes;
  }
  
  public function setWarning(AcceleratorTypesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(AcceleratorTypesScopedList::class, 'Google_Service_Compute_AcceleratorTypesScopedList');
