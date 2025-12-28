<?php


namespace Google\Service\CloudBuild;

class StepTemplate extends \Google\Collection
{
  protected $collection_key = 'volumeMounts';
  protected $envType = EnvVar::class;
  protected $envDataType = 'array';
  protected $volumeMountsType = VolumeMount::class;
  protected $volumeMountsDataType = 'array';

  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setVolumeMounts($volumeMounts)
  {
    $this->volumeMounts = $volumeMounts;
  }
  
  public function getVolumeMounts()
  {
    return $this->volumeMounts;
  }
}


class_alias(StepTemplate::class, 'Google_Service_CloudBuild_StepTemplate');
