<?php


namespace Google\Service\GKEOnPrem;

class EnrollBareMetalAdminClusterRequest extends \Google\Model
{
  
  public $bareMetalAdminClusterId;
  
  public $membership;

  
  public function setBareMetalAdminClusterId($bareMetalAdminClusterId)
  {
    $this->bareMetalAdminClusterId = $bareMetalAdminClusterId;
  }
  
  public function getBareMetalAdminClusterId()
  {
    return $this->bareMetalAdminClusterId;
  }
  
  public function setMembership($membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
}


class_alias(EnrollBareMetalAdminClusterRequest::class, 'Google_Service_GKEOnPrem_EnrollBareMetalAdminClusterRequest');
