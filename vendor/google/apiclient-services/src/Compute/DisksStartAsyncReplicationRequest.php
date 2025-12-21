<?php


namespace Google\Service\Compute;

class DisksStartAsyncReplicationRequest extends \Google\Model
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


class_alias(DisksStartAsyncReplicationRequest::class, 'Google_Service_Compute_DisksStartAsyncReplicationRequest');
