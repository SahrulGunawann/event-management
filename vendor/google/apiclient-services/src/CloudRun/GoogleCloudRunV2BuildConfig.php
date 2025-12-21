<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2BuildConfig extends \Google\Model
{
  
  public $baseImage;
  
  public $enableAutomaticUpdates;
  
  public $environmentVariables;
  
  public $functionTarget;
  
  public $imageUri;
  
  public $name;
  
  public $serviceAccount;
  
  public $sourceLocation;
  
  public $workerPool;

  
  public function setBaseImage($baseImage)
  {
    $this->baseImage = $baseImage;
  }
  
  public function getBaseImage()
  {
    return $this->baseImage;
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
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSourceLocation($sourceLocation)
  {
    $this->sourceLocation = $sourceLocation;
  }
  
  public function getSourceLocation()
  {
    return $this->sourceLocation;
  }
  
  public function setWorkerPool($workerPool)
  {
    $this->workerPool = $workerPool;
  }
  
  public function getWorkerPool()
  {
    return $this->workerPool;
  }
}


class_alias(GoogleCloudRunV2BuildConfig::class, 'Google_Service_CloudRun_GoogleCloudRunV2BuildConfig');
