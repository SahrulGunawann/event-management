<?php


namespace Google\Service\Compute;

class InterconnectAttachmentL2Forwarding extends \Google\Model
{
  protected $applianceMappingsType = InterconnectAttachmentL2ForwardingApplianceMapping::class;
  protected $applianceMappingsDataType = 'map';
  
  public $defaultApplianceIpAddress;
  protected $geneveHeaderType = InterconnectAttachmentL2ForwardingGeneveHeader::class;
  protected $geneveHeaderDataType = '';
  
  public $network;
  
  public $tunnelEndpointIpAddress;

  
  public function setApplianceMappings($applianceMappings)
  {
    $this->applianceMappings = $applianceMappings;
  }
  
  public function getApplianceMappings()
  {
    return $this->applianceMappings;
  }
  
  public function setDefaultApplianceIpAddress($defaultApplianceIpAddress)
  {
    $this->defaultApplianceIpAddress = $defaultApplianceIpAddress;
  }
  
  public function getDefaultApplianceIpAddress()
  {
    return $this->defaultApplianceIpAddress;
  }
  
  public function setGeneveHeader(InterconnectAttachmentL2ForwardingGeneveHeader $geneveHeader)
  {
    $this->geneveHeader = $geneveHeader;
  }
  
  public function getGeneveHeader()
  {
    return $this->geneveHeader;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setTunnelEndpointIpAddress($tunnelEndpointIpAddress)
  {
    $this->tunnelEndpointIpAddress = $tunnelEndpointIpAddress;
  }
  
  public function getTunnelEndpointIpAddress()
  {
    return $this->tunnelEndpointIpAddress;
  }
}


class_alias(InterconnectAttachmentL2Forwarding::class, 'Google_Service_Compute_InterconnectAttachmentL2Forwarding');
