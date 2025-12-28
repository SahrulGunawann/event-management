<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaCreateTargetSiteRequest extends \Google\Model
{
  
  public $parent;
  protected $targetSiteType = GoogleCloudDiscoveryengineV1betaTargetSite::class;
  protected $targetSiteDataType = '';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setTargetSite(GoogleCloudDiscoveryengineV1betaTargetSite $targetSite)
  {
    $this->targetSite = $targetSite;
  }
  
  public function getTargetSite()
  {
    return $this->targetSite;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaCreateTargetSiteRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaCreateTargetSiteRequest');
