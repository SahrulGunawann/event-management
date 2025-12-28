<?php


namespace Google\Service\ServiceControl;

class ThirdPartyPrincipal extends \Google\Model
{
  
  public $thirdPartyClaims;

  
  public function setThirdPartyClaims($thirdPartyClaims)
  {
    $this->thirdPartyClaims = $thirdPartyClaims;
  }
  
  public function getThirdPartyClaims()
  {
    return $this->thirdPartyClaims;
  }
}


class_alias(ThirdPartyPrincipal::class, 'Google_Service_ServiceControl_ThirdPartyPrincipal');
