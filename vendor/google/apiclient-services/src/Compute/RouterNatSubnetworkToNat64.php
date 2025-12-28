<?php


namespace Google\Service\Compute;

class RouterNatSubnetworkToNat64 extends \Google\Model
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


class_alias(RouterNatSubnetworkToNat64::class, 'Google_Service_Compute_RouterNatSubnetworkToNat64');
