<?php


namespace Google\Service\Networkconnectivity;

class LinkedInterconnectAttachments extends \Google\Collection
{
  protected $collection_key = 'uris';
  
  public $includeImportRanges;
  
  public $siteToSiteDataTransfer;
  
  public $uris;
  
  public $vpcNetwork;

  
  public function setIncludeImportRanges($includeImportRanges)
  {
    $this->includeImportRanges = $includeImportRanges;
  }
  
  public function getIncludeImportRanges()
  {
    return $this->includeImportRanges;
  }
  
  public function setSiteToSiteDataTransfer($siteToSiteDataTransfer)
  {
    $this->siteToSiteDataTransfer = $siteToSiteDataTransfer;
  }
  
  public function getSiteToSiteDataTransfer()
  {
    return $this->siteToSiteDataTransfer;
  }
  
  public function setUris($uris)
  {
    $this->uris = $uris;
  }
  
  public function getUris()
  {
    return $this->uris;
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


class_alias(LinkedInterconnectAttachments::class, 'Google_Service_Networkconnectivity_LinkedInterconnectAttachments');
