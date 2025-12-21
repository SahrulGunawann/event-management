<?php


namespace Google\Service\Compute;

class InstantSnapshotsScopedList extends \Google\Collection
{
  protected $collection_key = 'instantSnapshots';
  protected $instantSnapshotsType = InstantSnapshot::class;
  protected $instantSnapshotsDataType = 'array';
  protected $warningType = InstantSnapshotsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setInstantSnapshots($instantSnapshots)
  {
    $this->instantSnapshots = $instantSnapshots;
  }
  
  public function getInstantSnapshots()
  {
    return $this->instantSnapshots;
  }
  
  public function setWarning(InstantSnapshotsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(InstantSnapshotsScopedList::class, 'Google_Service_Compute_InstantSnapshotsScopedList');
