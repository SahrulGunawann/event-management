<?php


namespace Google\Service\DisplayVideo;

class InventorySourceAccessorsAdvertiserAccessors extends \Google\Collection
{
  protected $collection_key = 'advertiserIds';
  
  public $advertiserIds;

  
  public function setAdvertiserIds($advertiserIds)
  {
    $this->advertiserIds = $advertiserIds;
  }
  
  public function getAdvertiserIds()
  {
    return $this->advertiserIds;
  }
}


class_alias(InventorySourceAccessorsAdvertiserAccessors::class, 'Google_Service_DisplayVideo_InventorySourceAccessorsAdvertiserAccessors');
