<?php


namespace Google\Service\TPU;

class AttachedDisk extends \Google\Model
{
  
  public const MODE_DISK_MODE_UNSPECIFIED = 'DISK_MODE_UNSPECIFIED';
  
  public const MODE_READ_WRITE = 'READ_WRITE';
  
  public const MODE_READ_ONLY = 'READ_ONLY';
  
  public $mode;
  
  public $sourceDisk;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setSourceDisk($sourceDisk)
  {
    $this->sourceDisk = $sourceDisk;
  }
  
  public function getSourceDisk()
  {
    return $this->sourceDisk;
  }
}


class_alias(AttachedDisk::class, 'Google_Service_TPU_AttachedDisk');
