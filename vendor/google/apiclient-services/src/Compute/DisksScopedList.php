<?php


namespace Google\Service\Compute;

class DisksScopedList extends \Google\Collection
{
  protected $collection_key = 'disks';
  protected $disksType = Disk::class;
  protected $disksDataType = 'array';
  protected $warningType = DisksScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setWarning(DisksScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(DisksScopedList::class, 'Google_Service_Compute_DisksScopedList');
