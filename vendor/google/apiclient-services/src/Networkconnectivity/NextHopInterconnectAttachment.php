<?php


namespace Google\Service\Networkconnectivity;

class NextHopInterconnectAttachment extends \Google\Model
{
  
  public $siteToSiteDataTransfer;
  
  public $uri;
  
  public $vpcNetwork;

  
  public function setSiteToSiteDataTransfer($siteToSiteDataTransfer)
  {
    $this->siteToSiteDataTransfer = $siteToSiteDataTransfer;
  }
  
  public function getSiteToSiteDataTransfer()
  {
    return $this->siteToSiteDataTransfer;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setVpcNetwork($vpcNetwork)
  {
    $this->vpcNetwork = $vpcNetwork;
  }
  
  public function getVpcNetwork()
  {
    return $this->vpcNetwork;
  }
}


class_alias(NextHopInterconnectAttachment::class, 'Google_Service_Networkconnectivity_NextHopInterconnectAttachment');
