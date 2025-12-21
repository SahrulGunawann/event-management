<?php


namespace Google\Service\Compute;

class DiskTypesScopedList extends \Google\Collection
{
  protected $collection_key = 'diskTypes';
  protected $diskTypesType = DiskType::class;
  protected $diskTypesDataType = 'array';
  protected $warningType = DiskTypesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setDiskTypes($diskTypes)
  {
    $this->diskTypes = $diskTypes;
  }
  
  public function getDiskTypes()
  {
    return $this->diskTypes;
  }
  
  public function setWarning(DiskTypesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(DiskTypesScopedList::class, 'Google_Service_Compute_DiskTypesScopedList');
