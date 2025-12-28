<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSpec extends \Google\Collection
{
  protected $collection_key = 'groundingSources';
  protected $groundingSourcesType = GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSource::class;
  protected $groundingSourcesDataType = 'array';

  
  public function setGroundingSources($groundingSources)
  {
    $this->groundingSources = $groundingSources;
  }
  
  public function getGroundingSources()
  {
    return $this->groundingSources;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSpec');
