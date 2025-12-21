<?php


namespace Google\Service\GKEOnPrem;

class EnrollBareMetalStandaloneNodePoolRequest extends \Google\Model
{
  
  public $bareMetalStandaloneNodePoolId;
  
  public $validateOnly;

  
  public function setBareMetalStandaloneNodePoolId($bareMetalStandaloneNodePoolId)
  {
    $this->bareMetalStandaloneNodePoolId = $bareMetalStandaloneNodePoolId;
  }
  
  public function getBareMetalStandaloneNodePoolId()
  {
    return $this->bareMetalStandaloneNodePoolId;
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


class_alias(EnrollBareMetalStandaloneNodePoolRequest::class, 'Google_Service_GKEOnPrem_EnrollBareMetalStandaloneNodePoolRequest');
