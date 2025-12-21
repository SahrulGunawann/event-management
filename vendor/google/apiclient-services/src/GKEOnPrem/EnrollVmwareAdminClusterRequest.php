<?php


namespace Google\Service\GKEOnPrem;

class EnrollVmwareAdminClusterRequest extends \Google\Model
{
  
  public $membership;
  
  public $vmwareAdminClusterId;

  
  public function setMembership($membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
  
  public function setVmwareAdminClusterId($vmwareAdminClusterId)
  {
    $this->vmwareAdminClusterId = $vmwareAdminClusterId;
  }
  
  public function getVmwareAdminClusterId()
  {
    return $this->vmwareAdminClusterId;
  }
}


class_alias(EnrollVmwareAdminClusterRequest::class, 'Google_Service_GKEOnPrem_EnrollVmwareAdminClusterRequest');
