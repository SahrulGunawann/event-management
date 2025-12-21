<?php


namespace Google\Service\Dataproc;

class AutoscalingConfig extends \Google\Model
{
  
  public $policyUri;

  
  public function setPolicyUri($policyUri)
  {
    $this->policyUri = $policyUri;
  }
  
  public function getPolicyUri()
  {
    return $this->policyUri;
  }
}


class_alias(AutoscalingConfig::class, 'Google_Service_Dataproc_AutoscalingConfig');
