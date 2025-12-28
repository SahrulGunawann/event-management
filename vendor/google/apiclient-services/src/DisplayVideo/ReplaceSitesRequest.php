<?php


namespace Google\Service\DisplayVideo;

class ReplaceSitesRequest extends \Google\Collection
{
  protected $collection_key = 'newSites';
  
  public $advertiserId;
  protected $newSitesType = Site::class;
  protected $newSitesDataType = 'array';
  
  public $partnerId;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setNewSites($newSites)
  {
    $this->newSites = $newSites;
  }
  
  public function getNewSites()
  {
    return $this->newSites;
  }
  
  public function setPartnerId($partnerId)
  {
    $this->partnerId = $partnerId;
  }
  
  public function getPartnerId()
  {
    return $this->partnerId;
  }
}


class_alias(ReplaceSitesRequest::class, 'Google_Service_DisplayVideo_ReplaceSitesRequest');
