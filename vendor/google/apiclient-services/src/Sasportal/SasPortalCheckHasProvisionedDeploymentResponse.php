<?php


namespace Google\Service\Sasportal;

class SasPortalCheckHasProvisionedDeploymentResponse extends \Google\Model
{
  
  public $hasProvisionedDeployment;

  
  public function setHasProvisionedDeployment($hasProvisionedDeployment)
  {
    $this->hasProvisionedDeployment = $hasProvisionedDeployment;
  }
  
  public function getHasProvisionedDeployment()
  {
    return $this->hasProvisionedDeployment;
  }
}


class_alias(SasPortalCheckHasProvisionedDeploymentResponse::class, 'Google_Service_Sasportal_SasPortalCheckHasProvisionedDeploymentResponse');
