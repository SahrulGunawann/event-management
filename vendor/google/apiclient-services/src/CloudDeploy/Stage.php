<?php


namespace Google\Service\CloudDeploy;

class Stage extends \Google\Collection
{
  protected $collection_key = 'profiles';
  protected $deployParametersType = DeployParameters::class;
  protected $deployParametersDataType = 'array';
  
  public $profiles;
  protected $strategyType = Strategy::class;
  protected $strategyDataType = '';
  
  public $targetId;

  
  public function setDeployParameters($deployParameters)
  {
    $this->deployParameters = $deployParameters;
  }
  
  public function getDeployParameters()
  {
    return $this->deployParameters;
  }
  
  public function setProfiles($profiles)
  {
    $this->profiles = $profiles;
  }
  
  public function getProfiles()
  {
    return $this->profiles;
  }
  
  public function setStrategy(Strategy $strategy)
  {
    $this->strategy = $strategy;
  }
  
  public function getStrategy()
  {
    return $this->strategy;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
}


class_alias(Stage::class, 'Google_Service_CloudDeploy_Stage');
