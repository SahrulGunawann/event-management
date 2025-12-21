<?php


namespace Google\Service\Chromewebstore;

class DistributionChannel extends \Google\Model
{
  
  public $crxVersion;
  
  public $deployPercentage;

  
  public function setCrxVersion($crxVersion)
  {
    $this->crxVersion = $crxVersion;
  }
  
  public function getCrxVersion()
  {
    return $this->crxVersion;
  }
  
  public function setDeployPercentage($deployPercentage)
  {
    $this->deployPercentage = $deployPercentage;
  }
  
  public function getDeployPercentage()
  {
    return $this->deployPercentage;
  }
}


class_alias(DistributionChannel::class, 'Google_Service_Chromewebstore_DistributionChannel');
