<?php


namespace Google\Service\DisplayVideo;

class BulkEditSitesResponse extends \Google\Collection
{
  protected $collection_key = 'sites';
  protected $sitesType = Site::class;
  protected $sitesDataType = 'array';

  
  public function setSites($sites)
  {
    $this->sites = $sites;
  }
  
  public function getSites()
  {
    return $this->sites;
  }
}


class_alias(BulkEditSitesResponse::class, 'Google_Service_DisplayVideo_BulkEditSitesResponse');
