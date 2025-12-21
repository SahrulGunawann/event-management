<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaFetchSitemapsResponseSitemapMetadata extends \Google\Model
{
  protected $sitemapType = GoogleCloudDiscoveryengineV1betaSitemap::class;
  protected $sitemapDataType = '';

  
  public function setSitemap(GoogleCloudDiscoveryengineV1betaSitemap $sitemap)
  {
    $this->sitemap = $sitemap;
  }
  
  public function getSitemap()
  {
    return $this->sitemap;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaFetchSitemapsResponseSitemapMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaFetchSitemapsResponseSitemapMetadata');
