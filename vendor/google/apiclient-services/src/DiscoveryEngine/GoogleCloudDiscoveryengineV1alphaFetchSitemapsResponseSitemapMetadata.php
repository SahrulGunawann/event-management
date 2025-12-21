<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaFetchSitemapsResponseSitemapMetadata extends \Google\Model
{
  protected $sitemapType = GoogleCloudDiscoveryengineV1alphaSitemap::class;
  protected $sitemapDataType = '';

  
  public function setSitemap(GoogleCloudDiscoveryengineV1alphaSitemap $sitemap)
  {
    $this->sitemap = $sitemap;
  }
  
  public function getSitemap()
  {
    return $this->sitemap;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaFetchSitemapsResponseSitemapMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaFetchSitemapsResponseSitemapMetadata');
