<?php


namespace Google\Service\ContainerAnalysis;

class GrafeasV1beta1DeploymentDetails extends \Google\Model
{
  protected $deploymentType = Deployment::class;
  protected $deploymentDataType = '';

  
  public function setDeployment(Deployment $deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
}


class_alias(GrafeasV1beta1DeploymentDetails::class, 'Google_Service_ContainerAnalysis_GrafeasV1beta1DeploymentDetails');
