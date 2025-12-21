<?php


namespace Google\Service\Chromewebstore;

class DeployInfo extends \Google\Model
{
  
  public $deployPercentage;

  
  public function setDeployPercentage($deployPercentage)
  {
    $this->deployPercentage = $deployPercentage;
  }
  
  public function getDeployPercentage()
  {
    return $this->deployPercentage;
  }
}


class_alias(DeployInfo::class, 'Google_Service_Chromewebstore_DeployInfo');
