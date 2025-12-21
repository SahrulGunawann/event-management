<?php


namespace Google\Service\Baremetalsolution;

class ListVolumeSnapshotsResponse extends \Google\Collection
{
  protected $collection_key = 'volumeSnapshots';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $volumeSnapshotsType = VolumeSnapshot::class;
  protected $volumeSnapshotsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
  
  public function setVolumeSnapshots($volumeSnapshots)
  {
    $this->volumeSnapshots = $volumeSnapshots;
  }
  
  public function getVolumeSnapshots()
  {
    return $this->volumeSnapshots;
  }
}


class_alias(ListVolumeSnapshotsResponse::class, 'Google_Service_Baremetalsolution_ListVolumeSnapshotsResponse');
