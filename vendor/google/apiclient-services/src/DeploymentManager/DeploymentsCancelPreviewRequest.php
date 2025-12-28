<?php


namespace Google\Service\DeploymentManager;

class DeploymentsCancelPreviewRequest extends \Google\Model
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


class_alias(DeploymentsCancelPreviewRequest::class, 'Google_Service_DeploymentManager_DeploymentsCancelPreviewRequest');
