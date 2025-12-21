<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1RecrawlUrisRequest extends \Google\Collection
{
  protected $collection_key = 'uris';
  
  public $siteCredential;
  
  public $uris;

  
  public function setSiteCredential($siteCredential)
  {
    $this->siteCredential = $siteCredential;
  }
  
  public function getSiteCredential()
  {
    return $this->siteCredential;
  }
  
  public function setUris($uris)
  {
    $this->uris = $uris;
  }
  
  public function getUris()
  {
    return $this->uris;
  }
}


class_alias(GoogleCloudDiscoveryengineV1RecrawlUrisRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1RecrawlUrisRequest');
