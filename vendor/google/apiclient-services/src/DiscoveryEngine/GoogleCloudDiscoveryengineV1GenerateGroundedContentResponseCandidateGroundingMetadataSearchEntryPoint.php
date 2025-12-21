<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataSearchEntryPoint extends \Google\Model
{
  
  public $renderedContent;
  
  public $sdkBlob;

  
  public function setRenderedContent($renderedContent)
  {
    $this->renderedContent = $renderedContent;
  }
  
  public function getRenderedContent()
  {
    return $this->renderedContent;
  }
  
  public function setSdkBlob($sdkBlob)
  {
    $this->sdkBlob = $sdkBlob;
  }
  
  public function getSdkBlob()
  {
    return $this->sdkBlob;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataSearchEntryPoint::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataSearchEntryPoint');
