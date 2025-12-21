<?php


namespace Google\Service\Compute;

class BackendServiceLocalityLoadBalancingPolicyConfigCustomPolicy extends \Google\Model
{
  
  public $data;
  
  public $name;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(BackendServiceLocalityLoadBalancingPolicyConfigCustomPolicy::class, 'Google_Service_Compute_BackendServiceLocalityLoadBalancingPolicyConfigCustomPolicy');
