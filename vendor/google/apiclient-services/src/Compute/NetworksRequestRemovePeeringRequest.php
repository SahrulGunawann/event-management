<?php


namespace Google\Service\Compute;

class NetworksRequestRemovePeeringRequest extends \Google\Model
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


class_alias(NetworksRequestRemovePeeringRequest::class, 'Google_Service_Compute_NetworksRequestRemovePeeringRequest');
