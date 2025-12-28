<?php


namespace Google\Service\CloudBuild;

class WorkspaceBinding extends \Google\Model
{
  
  public $name;
  protected $secretType = SecretVolumeSource::class;
  protected $secretDataType = '';
  
  public $subPath;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecret(SecretVolumeSource $secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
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


class_alias(WorkspaceBinding::class, 'Google_Service_CloudBuild_WorkspaceBinding');
