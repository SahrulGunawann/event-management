<?php


namespace Google\Service\SecurityCommandCenter;

class DiskPath extends \Google\Model
{
  
  public $partitionUuid;
  
  public $relativePath;

  
  public function setPartitionUuid($partitionUuid)
  {
    $this->partitionUuid = $partitionUuid;
  }
  
  public function getPartitionUuid()
  {
    return $this->partitionUuid;
  }
  
  public function setRelativePath($relativePath)
  {
    $this->relativePath = $relativePath;
  }
  
  public function getRelativePath()
  {
    return $this->relativePath;
  }
}


class_alias(DiskPath::class, 'Google_Service_SecurityCommandCenter_DiskPath');
