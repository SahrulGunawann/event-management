<?php


namespace Google\Service\DisplayVideo;

class InventorySourceAccessors extends \Google\Model
{
  protected $advertisersType = InventorySourceAccessorsAdvertiserAccessors::class;
  protected $advertisersDataType = '';
  protected $partnerType = InventorySourceAccessorsPartnerAccessor::class;
  protected $partnerDataType = '';

  
  public function setAdvertisers(InventorySourceAccessorsAdvertiserAccessors $advertisers)
  {
    $this->advertisers = $advertisers;
  }
  
  public function getAdvertisers()
  {
    return $this->advertisers;
  }
  
  public function setPartner(InventorySourceAccessorsPartnerAccessor $partner)
  {
    $this->partner = $partner;
  }
  
  public function getPartner()
  {
    return $this->partner;
  }
}


class_alias(InventorySourceAccessors::class, 'Google_Service_DisplayVideo_InventorySourceAccessors');
