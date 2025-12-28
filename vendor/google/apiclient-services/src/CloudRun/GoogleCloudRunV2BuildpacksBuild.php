<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2BuildpacksBuild extends \Google\Model
{
  
  public $baseImage;
  
  public $cacheImageUri;
  
  public $enableAutomaticUpdates;
  
  public $environmentVariables;
  
  public $functionTarget;
  
  public $projectDescriptor;
  
  public $runtime;

  
  public function setBaseImage($baseImage)
  {
    $this->baseImage = $baseImage;
  }
  
  public function getBaseImage()
  {
    return $this->baseImage;
  }
  
  public function setCacheImageUri($cacheImageUri)
  {
    $this->cacheImageUri = $cacheImageUri;
  }
  
  public function getCacheImageUri()
  {
    return $this->cacheImageUri;
  }
  
  public function setEnableAutomaticUpdates($enableAutomaticUpdates)
  {
    $this->enableAutomaticUpdates = $enableAutomaticUpdates;
  }
  
  public function getEnableAutomaticUpdates()
  {
    return $this->enableAutomaticUpdates;
  }
  
  public function setEnvironmentVariables($environmentVariables)
  {
    $this->environmentVariables = $environmentVariables;
  }
  
  public function getEnvironmentVariables()
  {
    return $this->environmentVariables;
  }
  
  public function setFunctionTarget($functionTarget)
  {
    $this->functionTarget = $functionTarget;
  }
  
  public function getFunctionTarget()
  {
    return $this->functionTarget;
  }
  
  public function setProjectDescriptor($projectDescriptor)
  {
    $this->projectDescriptor = $projectDescriptor;
  }
  
  public function getProjectDescriptor()
  {
    return $this->projectDescriptor;
  }
  
  public function setRuntime($runtime)
  {
    $this->runtime = $runtime;
  }
  
  public function getRuntime()
  {
    return $this->runtime;
  }
}


class_alias(GoogleCloudRunV2BuildpacksBuild::class, 'Google_Service_CloudRun_GoogleCloudRunV2BuildpacksBuild');
