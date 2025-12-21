<?php


namespace Google\Service\Compute;

class StoragePoolsScopedList extends \Google\Collection
{
  protected $collection_key = 'storagePools';
  protected $storagePoolsType = StoragePool::class;
  protected $storagePoolsDataType = 'array';
  protected $warningType = StoragePoolsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setStoragePools($storagePools)
  {
    $this->storagePools = $storagePools;
  }
  
  public function getStoragePools()
  {
    return $this->storagePools;
  }
  
  public function setWarning(StoragePoolsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(StoragePoolsScopedList::class, 'Google_Service_Compute_StoragePoolsScopedList');
