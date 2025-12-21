<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1PurgeIdentityMappingsRequest extends \Google\Model
{
  
  public $filter;
  
  public $force;
  protected $inlineSourceType = GoogleCloudDiscoveryengineV1PurgeIdentityMappingsRequestInlineSource::class;
  protected $inlineSourceDataType = '';

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setInlineSource(GoogleCloudDiscoveryengineV1PurgeIdentityMappingsRequestInlineSource $inlineSource)
  {
    $this->inlineSource = $inlineSource;
  }
  
  public function getInlineSource()
  {
    return $this->inlineSource;
  }
}


class_alias(GoogleCloudDiscoveryengineV1PurgeIdentityMappingsRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1PurgeIdentityMappingsRequest');
