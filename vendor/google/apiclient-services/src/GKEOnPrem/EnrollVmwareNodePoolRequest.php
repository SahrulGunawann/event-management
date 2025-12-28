<?php


namespace Google\Service\GKEOnPrem;

class EnrollVmwareNodePoolRequest extends \Google\Model
{
  
  public $vmwareNodePoolId;

  
  public function setVmwareNodePoolId($vmwareNodePoolId)
  {
    $this->vmwareNodePoolId = $vmwareNodePoolId;
  }
  
  public function getVmwareNodePoolId()
  {
    return $this->vmwareNodePoolId;
  }
}


class_alias(EnrollVmwareNodePoolRequest::class, 'Google_Service_GKEOnPrem_EnrollVmwareNodePoolRequest');
