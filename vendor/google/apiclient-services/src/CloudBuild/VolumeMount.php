<?php


namespace Google\Service\CloudBuild;

class VolumeMount extends \Google\Model
{
  
  public $mountPath;
  
  public $name;
  
  public $readOnly;
  
  public $subPath;
  
  public $subPathExpr;

  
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
  
  public function setReadOnly($readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
  }
  
  public function setSubPath($subPath)
  {
    $this->subPath = $subPath;
  }
  
  public function getSubPath()
  {
    return $this->subPath;
  }
  
  public function setSubPathExpr($subPathExpr)
  {
    $this->subPathExpr = $subPathExpr;
  }
  
  public function getSubPathExpr()
  {
    return $this->subPathExpr;
  }
}


class_alias(VolumeMount::class, 'Google_Service_CloudBuild_VolumeMount');
