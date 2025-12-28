<?php


namespace Google\Service\Baremetalsolution;

class VlanAttachment extends \Google\Model
{
  
  public $id;
  
  public $interconnectAttachment;
  
  public $pairingKey;
  
  public $peerIp;
  
  public $peerVlanId;
  protected $qosPolicyType = QosPolicy::class;
  protected $qosPolicyDataType = '';
  
  public $routerIp;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInterconnectAttachment($interconnectAttachment)
  {
    $this->interconnectAttachment = $interconnectAttachment;
  }
  
  public function getInterconnectAttachment()
  {
    return $this->interconnectAttachment;
  }
  
  public function setPairingKey($pairingKey)
  {
    $this->pairingKey = $pairingKey;
  }
  
  public function getPairingKey()
  {
    return $this->pairingKey;
  }
  
  public function setPeerIp($peerIp)
  {
    $this->peerIp = $peerIp;
  }
  
  public function getPeerIp()
  {
    return $this->peerIp;
  }
  
  public function setPeerVlanId($peerVlanId)
  {
    $this->peerVlanId = $peerVlanId;
  }
  
  public function getPeerVlanId()
  {
    return $this->peerVlanId;
  }
  
  public function setQosPolicy(QosPolicy $qosPolicy)
  {
    $this->qosPolicy = $qosPolicy;
  }
  
  public function getQosPolicy()
  {
    return $this->qosPolicy;
  }
  
  public function setRouterIp($routerIp)
  {
    $this->routerIp = $routerIp;
  }
  
  public function getRouterIp()
  {
    return $this->routerIp;
  }
}


class_alias(VlanAttachment::class, 'Google_Service_Baremetalsolution_VlanAttachment');
