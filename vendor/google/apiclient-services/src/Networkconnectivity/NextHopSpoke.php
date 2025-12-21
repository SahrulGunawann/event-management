<?php


namespace Google\Service\Networkconnectivity;

class NextHopSpoke extends \Google\Model
{
  
  public $siteToSiteDataTransfer;
  
  public $uri;

  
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
}


class_alias(NextHopSpoke::class, 'Google_Service_Networkconnectivity_NextHopSpoke');
