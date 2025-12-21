<?php


namespace Google\Service\GKEOnPrem;

class EnrollBareMetalNodePoolRequest extends \Google\Model
{
  
  public $bareMetalNodePoolId;
  
  public $validateOnly;

  
  public function setBareMetalNodePoolId($bareMetalNodePoolId)
  {
    $this->bareMetalNodePoolId = $bareMetalNodePoolId;
  }
  
  public function getBareMetalNodePoolId()
  {
    return $this->bareMetalNodePoolId;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(EnrollBareMetalNodePoolRequest::class, 'Google_Service_GKEOnPrem_EnrollBareMetalNodePoolRequest');
