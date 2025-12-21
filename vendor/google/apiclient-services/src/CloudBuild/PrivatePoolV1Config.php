<?php


namespace Google\Service\CloudBuild;

class PrivatePoolV1Config extends \Google\Model
{
  protected $networkConfigType = NetworkConfig::class;
  protected $networkConfigDataType = '';
  protected $workerConfigType = WorkerConfig::class;
  protected $workerConfigDataType = '';

  
  public function setNetworkConfig(NetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setWorkerConfig(WorkerConfig $workerConfig)
  {
    $this->workerConfig = $workerConfig;
  }
  
  public function getWorkerConfig()
  {
    return $this->workerConfig;
  }
}


class_alias(PrivatePoolV1Config::class, 'Google_Service_CloudBuild_PrivatePoolV1Config');
