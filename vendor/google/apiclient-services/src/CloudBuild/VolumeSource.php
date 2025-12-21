<?php


namespace Google\Service\CloudBuild;

class VolumeSource extends \Google\Model
{
  protected $emptyDirType = EmptyDirVolumeSource::class;
  protected $emptyDirDataType = '';
  
  public $name;

  
  public function setEmptyDir(EmptyDirVolumeSource $emptyDir)
  {
    $this->emptyDir = $emptyDir;
  }
  
  public function getEmptyDir()
  {
    return $this->emptyDir;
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


class_alias(VolumeSource::class, 'Google_Service_CloudBuild_VolumeSource');
