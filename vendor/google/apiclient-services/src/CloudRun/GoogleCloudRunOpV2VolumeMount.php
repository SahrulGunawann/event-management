<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2VolumeMount extends \Google\Model
{
  
  public $mountPath;
  
  public $name;

  
  public function setMountPath($mountPath)
  {
    $this->mountPath = $mountPath;
  }
  
  public function getMountPath()
  {
    return $this->mountPath;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudRunOpV2VolumeMount::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2VolumeMount');
