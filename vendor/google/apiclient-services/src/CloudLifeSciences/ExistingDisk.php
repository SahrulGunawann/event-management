<?php


namespace Google\Service\CloudLifeSciences;

class ExistingDisk extends \Google\Model
{
  
  public $disk;

  
  public function setDisk($disk)
  {
    $this->disk = $disk;
  }
  
  public function getDisk()
  {
    return $this->disk;
  }
}


class_alias(ExistingDisk::class, 'Google_Service_CloudLifeSciences_ExistingDisk');
