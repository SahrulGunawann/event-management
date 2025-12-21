<?php


namespace Google\Service\NetworkSecurity;

class CustomInterceptProfile extends \Google\Model
{
  
  public $interceptEndpointGroup;

  
  public function setInterceptEndpointGroup($interceptEndpointGroup)
  {
    $this->interceptEndpointGroup = $interceptEndpointGroup;
  }
  
  public function getInterceptEndpointGroup()
  {
    return $this->interceptEndpointGroup;
  }
}


class_alias(CustomInterceptProfile::class, 'Google_Service_NetworkSecurity_CustomInterceptProfile');
