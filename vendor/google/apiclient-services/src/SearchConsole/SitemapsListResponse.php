<?php


namespace Google\Service\SearchConsole;

class SitemapsListResponse extends \Google\Collection
{
  protected $collection_key = 'sitemap';
  protected $sitemapType = WmxSitemap::class;
  protected $sitemapDataType = 'array';

  
  public function setSitemap($sitemap)
  {
    $this->sitemap = $sitemap;
  }
  
  public function getSitemap()
  {
    return $this->sitemap;
  }
}


class_alias(SitemapsListResponse::class, 'Google_Service_SearchConsole_SitemapsListResponse');
