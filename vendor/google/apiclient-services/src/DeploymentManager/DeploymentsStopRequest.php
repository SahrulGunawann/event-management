<?php


namespace Google\Service\DeploymentManager;

class DeploymentsStopRequest extends \Google\Model
{
  
  public $fingerprint;

  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
}


class_alias(DeploymentsStopRequest::class, 'Google_Service_DeploymentManager_DeploymentsStopRequest');
