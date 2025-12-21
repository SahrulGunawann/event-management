<?php


namespace Google\Service\CloudDeploy;

class Strategy extends \Google\Model
{
  protected $canaryType = Canary::class;
  protected $canaryDataType = '';
  protected $standardType = Standard::class;
  protected $standardDataType = '';

  
  public function setCanary(Canary $canary)
  {
    $this->canary = $canary;
  }
  
  public function getCanary()
  {
    return $this->canary;
  }
  
  public function setStandard(Standard $standard)
  {
    $this->standard = $standard;
  }
  
  public function getStandard()
  {
    return $this->standard;
  }
}


class_alias(Strategy::class, 'Google_Service_CloudDeploy_Strategy');
