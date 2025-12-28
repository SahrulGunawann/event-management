<?php


namespace Google\Service\DeploymentManager;

class ResourceAccessControl extends \Google\Model
{
  
  public $gcpIamPolicy;

  
  public function setGcpIamPolicy($gcpIamPolicy)
  {
    $this->gcpIamPolicy = $gcpIamPolicy;
  }
  
  public function getGcpIamPolicy()
  {
    return $this->gcpIamPolicy;
  }
}


class_alias(ResourceAccessControl::class, 'Google_Service_DeploymentManager_ResourceAccessControl');
