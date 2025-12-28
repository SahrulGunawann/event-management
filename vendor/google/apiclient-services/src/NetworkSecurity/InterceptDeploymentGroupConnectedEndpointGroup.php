<?php


namespace Google\Service\NetworkSecurity;

class InterceptDeploymentGroupConnectedEndpointGroup extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(InterceptDeploymentGroupConnectedEndpointGroup::class, 'Google_Service_NetworkSecurity_InterceptDeploymentGroupConnectedEndpointGroup');
