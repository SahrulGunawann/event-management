<?php


namespace Google\Service\NetworkSecurity;

class CustomMirroringProfile extends \Google\Model
{
  
  public $mirroringEndpointGroup;

  
  public function setMirroringEndpointGroup($mirroringEndpointGroup)
  {
    $this->mirroringEndpointGroup = $mirroringEndpointGroup;
  }
  
  public function getMirroringEndpointGroup()
  {
    return $this->mirroringEndpointGroup;
  }
}


class_alias(CustomMirroringProfile::class, 'Google_Service_NetworkSecurity_CustomMirroringProfile');
