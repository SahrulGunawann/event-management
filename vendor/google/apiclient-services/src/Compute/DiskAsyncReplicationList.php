<?php


namespace Google\Service\Compute;

class DiskAsyncReplicationList extends \Google\Model
{
  protected $asyncReplicationDiskType = DiskAsyncReplication::class;
  protected $asyncReplicationDiskDataType = '';

  
  public function setAsyncReplicationDisk(DiskAsyncReplication $asyncReplicationDisk)
  {
    $this->asyncReplicationDisk = $asyncReplicationDisk;
  }
  
  public function getAsyncReplicationDisk()
  {
    return $this->asyncReplicationDisk;
  }
}


class_alias(DiskAsyncReplicationList::class, 'Google_Service_Compute_DiskAsyncReplicationList');
