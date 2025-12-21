<?php


namespace Google\Service\Sasportal;

class SasPortalGcpProjectDeployment extends \Google\Model
{
  protected $deploymentType = SasPortalDeployment::class;
  protected $deploymentDataType = '';
  
  public $hasEnabledAnalytics;

  
  public function setDeployment(SasPortalDeployment $deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setHasEnabledAnalytics($hasEnabledAnalytics)
  {
    $this->hasEnabledAnalytics = $hasEnabledAnalytics;
  }
  
  public function getHasEnabledAnalytics()
  {
    return $this->hasEnabledAnalytics;
  }
}


class_alias(SasPortalGcpProjectDeployment::class, 'Google_Service_Sasportal_SasPortalGcpProjectDeployment');
