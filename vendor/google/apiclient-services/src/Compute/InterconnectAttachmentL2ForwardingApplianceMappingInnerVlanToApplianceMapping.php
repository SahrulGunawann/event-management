<?php


namespace Google\Service\Compute;

class InterconnectAttachmentL2ForwardingApplianceMappingInnerVlanToApplianceMapping extends \Google\Collection
{
  protected $collection_key = 'innerVlanTags';
  
  public $innerApplianceIpAddress;
  
  public $innerVlanTags;

  
  public function setInnerApplianceIpAddress($innerApplianceIpAddress)
  {
    $this->innerApplianceIpAddress = $innerApplianceIpAddress;
  }
  
  public function getInnerApplianceIpAddress()
  {
    return $this->innerApplianceIpAddress;
  }
  
  public function setInnerVlanTags($innerVlanTags)
  {
    $this->innerVlanTags = $innerVlanTags;
  }
  
  public function getInnerVlanTags()
  {
    return $this->innerVlanTags;
  }
}


class_alias(InterconnectAttachmentL2ForwardingApplianceMappingInnerVlanToApplianceMapping::class, 'Google_Service_Compute_InterconnectAttachmentL2ForwardingApplianceMappingInnerVlanToApplianceMapping');
