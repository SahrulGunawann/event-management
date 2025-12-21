<?php


namespace Google\Service\VMwareEngine;

class Subnet extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_RECONCILING = 'RECONCILING';
  
  public const STATE_FAILED = 'FAILED';
  
  public $gatewayIp;
  
  public $ipCidrRange;
  
  public $name;
  
  public $state;
  
  public $type;
  
  public $vlanId;

  
  public function setGatewayIp($gatewayIp)
  {
    $this->gatewayIp = $gatewayIp;
  }
  
  public function getGatewayIp()
  {
    return $this->gatewayIp;
  }
  
  public function setIpCidrRange($ipCidrRange)
  {
    $this->ipCidrRange = $ipCidrRange;
  }
  
  public function getIpCidrRange()
  {
    return $this->ipCidrRange;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVlanId($vlanId)
  {
    $this->vlanId = $vlanId;
  }
  
  public function getVlanId()
  {
    return $this->vlanId;
  }
}


class_alias(Subnet::class, 'Google_Service_VMwareEngine_Subnet');
