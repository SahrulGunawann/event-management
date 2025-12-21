<?php


namespace Google\Service\DisplayVideo;

class BulkEditSitesRequest extends \Google\Collection
{
  protected $collection_key = 'deletedSites';
  
  public $advertiserId;
  protected $createdSitesType = Site::class;
  protected $createdSitesDataType = 'array';
  
  public $deletedSites;
  
  public $partnerId;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setCreatedSites($createdSites)
  {
    $this->createdSites = $createdSites;
  }
  
  public function getCreatedSites()
  {
    return $this->createdSites;
  }
  
  public function setDeletedSites($deletedSites)
  {
    $this->deletedSites = $deletedSites;
  }
  
  public function getDeletedSites()
  {
    return $this->deletedSites;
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


class_alias(BulkEditSitesRequest::class, 'Google_Service_DisplayVideo_BulkEditSitesRequest');
