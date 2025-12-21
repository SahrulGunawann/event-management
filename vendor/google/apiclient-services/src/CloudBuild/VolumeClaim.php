<?php


namespace Google\Service\CloudBuild;

class VolumeClaim extends \Google\Model
{
  
  public $storage;

  
  public function setStorage($storage)
  {
    $this->storage = $storage;
  }
  
  public function getStorage()
  {
    return $this->storage;
  }
}


class_alias(VolumeClaim::class, 'Google_Service_CloudBuild_VolumeClaim');
