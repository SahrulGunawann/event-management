<?php


namespace Google\Service\Compute;

class RegionDisksStartAsyncReplicationRequest extends \Google\Model
{
  
  public $asyncSecondaryDisk;

  
  public function setAsyncSecondaryDisk($asyncSecondaryDisk)
  {
    $this->asyncSecondaryDisk = $asyncSecondaryDisk;
  }
  
  public function getAsyncSecondaryDisk()
  {
    return $this->asyncSecondaryDisk;
  }
}


class_alias(RegionDisksStartAsyncReplicationRequest::class, 'Google_Service_Compute_RegionDisksStartAsyncReplicationRequest');
