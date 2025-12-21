<?php


namespace Google\Service\SASPortalTesting;

class SasPortalProvisionDeploymentRequest extends \Google\Model
{
  
  public $newDeploymentDisplayName;
  
  public $newOrganizationDisplayName;
  
  public $organizationId;

  
  public function setNewDeploymentDisplayName($newDeploymentDisplayName)
  {
    $this->newDeploymentDisplayName = $newDeploymentDisplayName;
  }
  
  public function getNewDeploymentDisplayName()
  {
    return $this->newDeploymentDisplayName;
  }
  
  public function setNewOrganizationDisplayName($newOrganizationDisplayName)
  {
    $this->newOrganizationDisplayName = $newOrganizationDisplayName;
  }
  
  public function getNewOrganizationDisplayName()
  {
    return $this->newOrganizationDisplayName;
  }
  
  public function setOrganizationId($organizationId)
  {
    $this->organizationId = $organizationId;
  }
  
  public function getOrganizationId()
  {
    return $this->organizationId;
  }
}


class_alias(SasPortalProvisionDeploymentRequest::class, 'Google_Service_SASPortalTesting_SasPortalProvisionDeploymentRequest');
