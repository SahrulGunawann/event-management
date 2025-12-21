<?php


namespace Google\Service\AndroidManagement;

class MediaMountEvent extends \Google\Model
{
  
  public $mountPoint;
  
  public $volumeLabel;

  
  public function setMountPoint($mountPoint)
  {
    $this->mountPoint = $mountPoint;
  }
  
  public function getMountPoint()
  {
    return $this->mountPoint;
  }
  
  public function setVolumeLabel($volumeLabel)
  {
    $this->volumeLabel = $volumeLabel;
  }
  
  public function getVolumeLabel()
  {
    return $this->volumeLabel;
  }
}


class_alias(MediaMountEvent::class, 'Google_Service_AndroidManagement_MediaMountEvent');
