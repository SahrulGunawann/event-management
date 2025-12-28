<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2VolumeMount extends \Google\Model
{
  
  public $mountPath;
  
  public $name;
  
  public $subPath;

  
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
  
  public function setSubPath($subPath)
  {
    $this->subPath = $subPath;
  }
  
  public function getSubPath()
  {
    return $this->subPath;
  }
}


class_alias(GoogleCloudRunV2VolumeMount::class, 'Google_Service_CloudRun_GoogleCloudRunV2VolumeMount');
