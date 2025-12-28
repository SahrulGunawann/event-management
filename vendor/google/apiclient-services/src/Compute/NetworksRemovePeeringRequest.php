<?php


namespace Google\Service\Compute;

class NetworksRemovePeeringRequest extends \Google\Model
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


class_alias(NetworksRemovePeeringRequest::class, 'Google_Service_Compute_NetworksRemovePeeringRequest');
