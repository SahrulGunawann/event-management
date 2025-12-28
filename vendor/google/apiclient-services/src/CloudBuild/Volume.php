<?php


namespace Google\Service\CloudBuild;

class Volume extends \Google\Model
{
  
  public $name;
  
  public $path;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(Volume::class, 'Google_Service_CloudBuild_Volume');
