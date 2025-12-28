<?php


namespace Google\Service\CloudDeploy;

class CustomCanaryDeployment extends \Google\Collection
{
  protected $collection_key = 'phaseConfigs';
  protected $phaseConfigsType = PhaseConfig::class;
  protected $phaseConfigsDataType = 'array';

  
  public function setPhaseConfigs($phaseConfigs)
  {
    $this->phaseConfigs = $phaseConfigs;
  }
  
  public function getPhaseConfigs()
  {
    return $this->phaseConfigs;
  }
}


class_alias(CustomCanaryDeployment::class, 'Google_Service_CloudDeploy_CustomCanaryDeployment');
