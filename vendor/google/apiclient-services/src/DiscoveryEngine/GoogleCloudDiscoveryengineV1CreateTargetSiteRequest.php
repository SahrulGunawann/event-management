<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CreateTargetSiteRequest extends \Google\Model
{
  
  public $parent;
  protected $targetSiteType = GoogleCloudDiscoveryengineV1TargetSite::class;
  protected $targetSiteDataType = '';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setTargetSite(GoogleCloudDiscoveryengineV1TargetSite $targetSite)
  {
    $this->targetSite = $targetSite;
  }
  
  public function getTargetSite()
  {
    return $this->targetSite;
  }
}


class_alias(GoogleCloudDiscoveryengineV1CreateTargetSiteRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CreateTargetSiteRequest');
