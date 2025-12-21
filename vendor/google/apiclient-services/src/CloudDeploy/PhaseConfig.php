<?php


namespace Google\Service\CloudDeploy;

class PhaseConfig extends \Google\Collection
{
  protected $collection_key = 'profiles';
  
  public $percentage;
  
  public $phaseId;
  protected $postdeployType = Postdeploy::class;
  protected $postdeployDataType = '';
  protected $predeployType = Predeploy::class;
  protected $predeployDataType = '';
  
  public $profiles;
  
  public $verify;

  
  public function setPercentage($percentage)
  {
    $this->percentage = $percentage;
  }
  
  public function getPercentage()
  {
    return $this->percentage;
  }
  
  public function setPhaseId($phaseId)
  {
    $this->phaseId = $phaseId;
  }
  
  public function getPhaseId()
  {
    return $this->phaseId;
  }
  
  public function setPostdeploy(Postdeploy $postdeploy)
  {
    $this->postdeploy = $postdeploy;
  }
  
  public function getPostdeploy()
  {
    return $this->postdeploy;
  }
  
  public function setPredeploy(Predeploy $predeploy)
  {
    $this->predeploy = $predeploy;
  }
  
  public function getPredeploy()
  {
    return $this->predeploy;
  }
  
  public function setProfiles($profiles)
  {
    $this->profiles = $profiles;
  }
  
  public function getProfiles()
  {
    return $this->profiles;
  }
  
  public function setVerify($verify)
  {
    $this->verify = $verify;
  }
  
  public function getVerify()
  {
    return $this->verify;
  }
}


class_alias(PhaseConfig::class, 'Google_Service_CloudDeploy_PhaseConfig');
