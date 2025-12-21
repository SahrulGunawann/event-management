<?php


namespace Google\Service\Appengine;

class CloudBuildOptions extends \Google\Model
{
  
  public $appYamlPath;
  
  public $cloudBuildTimeout;

  
  public function setAppYamlPath($appYamlPath)
  {
    $this->appYamlPath = $appYamlPath;
  }
  
  public function getAppYamlPath()
  {
    return $this->appYamlPath;
  }
  
  public function setCloudBuildTimeout($cloudBuildTimeout)
  {
    $this->cloudBuildTimeout = $cloudBuildTimeout;
  }
  
  public function getCloudBuildTimeout()
  {
    return $this->cloudBuildTimeout;
  }
}


class_alias(CloudBuildOptions::class, 'Google_Service_Appengine_CloudBuildOptions');
