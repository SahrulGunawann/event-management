<?php


namespace Google\Service\CloudFunctions;

class OnDeployUpdatePolicy extends \Google\Model
{
  
  public $runtimeVersion;

  
  public function setRuntimeVersion($runtimeVersion)
  {
    $this->runtimeVersion = $runtimeVersion;
  }
  
  public function getRuntimeVersion()
  {
    return $this->runtimeVersion;
  }
}


class_alias(OnDeployUpdatePolicy::class, 'Google_Service_CloudFunctions_OnDeployUpdatePolicy');
