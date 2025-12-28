<?php


namespace Google\Service\BeyondCorp;

class ClientConnectorService extends \Google\Model
{
  
  public $createTime;
  
  public $displayName;
  protected $egressType = Egress::class;
  protected $egressDataType = '';
  protected $ingressType = Ingress::class;
  protected $ingressDataType = '';
  
  public $name;
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEgress(Egress $egress)
  {
    $this->egress = $egress;
  }
  
  public function getEgress()
  {
    return $this->egress;
  }
  
  public function setIngress(Ingress $ingress)
  {
    $this->ingress = $ingress;
  }
  
  public function getIngress()
  {
    return $this->ingress;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ClientConnectorService::class, 'Google_Service_BeyondCorp_ClientConnectorService');
