<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaFetchSitemapsResponse extends \Google\Collection
{
  protected $collection_key = 'sitemapsMetadata';
  protected $sitemapsMetadataType = GoogleCloudDiscoveryengineV1betaFetchSitemapsResponseSitemapMetadata::class;
  protected $sitemapsMetadataDataType = 'array';

  
  public function setSitemapsMetadata($sitemapsMetadata)
  {
    $this->sitemapsMetadata = $sitemapsMetadata;
  }
  
  public function getSitemapsMetadata()
  {
    return $this->sitemapsMetadata;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaFetchSitemapsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaFetchSitemapsResponse');
