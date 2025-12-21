<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ImportIdentityMappingsRequest extends \Google\Model
{
  protected $inlineSourceType = GoogleCloudDiscoveryengineV1ImportIdentityMappingsRequestInlineSource::class;
  protected $inlineSourceDataType = '';

  
  public function setInlineSource(GoogleCloudDiscoveryengineV1ImportIdentityMappingsRequestInlineSource $inlineSource)
  {
    $this->inlineSource = $inlineSource;
  }
  
  public function getInlineSource()
  {
    return $this->inlineSource;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ImportIdentityMappingsRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ImportIdentityMappingsRequest');
