<?php


namespace Google\Service\NetworkSecurity;

class MirroringDeploymentGroupConnectedEndpointGroup extends \Google\Model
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


class_alias(MirroringDeploymentGroupConnectedEndpointGroup::class, 'Google_Service_NetworkSecurity_MirroringDeploymentGroupConnectedEndpointGroup');
