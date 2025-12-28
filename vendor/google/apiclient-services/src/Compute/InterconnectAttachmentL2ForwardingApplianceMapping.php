<?php


namespace Google\Service\Compute;

class InterconnectAttachmentL2ForwardingApplianceMapping extends \Google\Collection
{
  protected $collection_key = 'innerVlanToApplianceMappings';
  
  public $applianceIpAddress;
  protected $innerVlanToApplianceMappingsType = InterconnectAttachmentL2ForwardingApplianceMappingInnerVlanToApplianceMapping::class;
  protected $innerVlanToApplianceMappingsDataType = 'array';
  
  public $name;

  
  public function setApplianceIpAddress($applianceIpAddress)
  {
    $this->applianceIpAddress = $applianceIpAddress;
  }
  
  public function getApplianceIpAddress()
  {
    return $this->applianceIpAddress;
  }
  
  public function setInnerVlanToApplianceMappings($innerVlanToApplianceMappings)
  {
    $this->innerVlanToApplianceMappings = $innerVlanToApplianceMappings;
  }
  
  public function getInnerVlanToApplianceMappings()
  {
    return $this->innerVlanToApplianceMappings;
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


class_alias(InterconnectAttachmentL2ForwardingApplianceMapping::class, 'Google_Service_Compute_InterconnectAttachmentL2ForwardingApplianceMapping');
