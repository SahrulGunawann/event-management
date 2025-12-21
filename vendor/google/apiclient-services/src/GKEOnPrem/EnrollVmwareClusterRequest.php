<?php


namespace Google\Service\GKEOnPrem;

class EnrollVmwareClusterRequest extends \Google\Model
{
  
  public $adminClusterMembership;
  
  public $localName;
  
  public $validateOnly;
  
  public $vmwareClusterId;

  
  public function setAdminClusterMembership($adminClusterMembership)
  {
    $this->adminClusterMembership = $adminClusterMembership;
  }
  
  public function getAdminClusterMembership()
  {
    return $this->adminClusterMembership;
  }
  
  public function setLocalName($localName)
  {
    $this->localName = $localName;
  }
  
  public function getLocalName()
  {
    return $this->localName;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
  
  public function setVmwareClusterId($vmwareClusterId)
  {
    $this->vmwareClusterId = $vmwareClusterId;
  }
  
  public function getVmwareClusterId()
  {
    return $this->vmwareClusterId;
  }
}


class_alias(EnrollVmwareClusterRequest::class, 'Google_Service_GKEOnPrem_EnrollVmwareClusterRequest');
