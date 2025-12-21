<?php


namespace Google\Service\Compute;

class StoragePoolTypesScopedList extends \Google\Collection
{
  protected $collection_key = 'storagePoolTypes';
  protected $storagePoolTypesType = StoragePoolType::class;
  protected $storagePoolTypesDataType = 'array';
  protected $warningType = StoragePoolTypesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setStoragePoolTypes($storagePoolTypes)
  {
    $this->storagePoolTypes = $storagePoolTypes;
  }
  
  public function getStoragePoolTypes()
  {
    return $this->storagePoolTypes;
  }
  
  public function setWarning(StoragePoolTypesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(StoragePoolTypesScopedList::class, 'Google_Service_Compute_StoragePoolTypesScopedList');
