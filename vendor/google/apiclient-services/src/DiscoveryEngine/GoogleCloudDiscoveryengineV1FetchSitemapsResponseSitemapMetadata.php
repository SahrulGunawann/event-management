<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1FetchSitemapsResponseSitemapMetadata extends \Google\Model
{
  protected $sitemapType = GoogleCloudDiscoveryengineV1Sitemap::class;
  protected $sitemapDataType = '';

  
  public function setSitemap(GoogleCloudDiscoveryengineV1Sitemap $sitemap)
  {
    $this->sitemap = $sitemap;
  }
  
  public function getSitemap()
  {
    return $this->sitemap;
  }
}


class_alias(GoogleCloudDiscoveryengineV1FetchSitemapsResponseSitemapMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1FetchSitemapsResponseSitemapMetadata');
