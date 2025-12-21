<?php


namespace Google\Service\Baremetalsolution;

class VRF extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_PROVISIONED = 'PROVISIONED';
  protected $collection_key = 'vlanAttachments';
  
  public $name;
  protected $qosPolicyType = QosPolicy::class;
  protected $qosPolicyDataType = '';
  
  public $state;
  protected $vlanAttachmentsType = VlanAttachment::class;
  protected $vlanAttachmentsDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQosPolicy(QosPolicy $qosPolicy)
  {
    $this->qosPolicy = $qosPolicy;
  }
  
  public function getQosPolicy()
  {
    return $this->qosPolicy;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVlanAttachments($vlanAttachments)
  {
    $this->vlanAttachments = $vlanAttachments;
  }
  
  public function getVlanAttachments()
  {
    return $this->vlanAttachments;
  }
}


class_alias(VRF::class, 'Google_Service_Baremetalsolution_VRF');
