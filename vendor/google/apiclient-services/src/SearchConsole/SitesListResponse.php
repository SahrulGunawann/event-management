<?php


namespace Google\Service\SearchConsole;

class SitesListResponse extends \Google\Collection
{
  protected $collection_key = 'siteEntry';
  protected $siteEntryType = WmxSite::class;
  protected $siteEntryDataType = 'array';

  
  public function setSiteEntry($siteEntry)
  {
    $this->siteEntry = $siteEntry;
  }
  
  public function getSiteEntry()
  {
    return $this->siteEntry;
  }
}


class_alias(SitesListResponse::class, 'Google_Service_SearchConsole_SitesListResponse');
