<?php


namespace Google\Service\AdExchangeBuyerII;

class ServingContext extends \Google\Model
{
  
  public const ALL_SIMPLE_CONTEXT = 'SIMPLE_CONTEXT';
  
  public $all;
  protected $appTypeType = AppContext::class;
  protected $appTypeDataType = '';
  protected $auctionTypeType = AuctionContext::class;
  protected $auctionTypeDataType = '';
  protected $locationType = LocationContext::class;
  protected $locationDataType = '';
  protected $platformType = PlatformContext::class;
  protected $platformDataType = '';
  protected $securityTypeType = SecurityContext::class;
  protected $securityTypeDataType = '';

  
  public function setAll($all)
  {
    $this->all = $all;
  }
  
  public function getAll()
  {
    return $this->all;
  }
  
  public function setAppType(AppContext $appType)
  {
    $this->appType = $appType;
  }
  
  public function getAppType()
  {
    return $this->appType;
  }
  
  public function setAuctionType(AuctionContext $auctionType)
  {
    $this->auctionType = $auctionType;
  }
  
  public function getAuctionType()
  {
    return $this->auctionType;
  }
  
  public function setLocation(LocationContext $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setPlatform(PlatformContext $platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
  
  public function setSecurityType(SecurityContext $securityType)
  {
    $this->securityType = $securityType;
  }
  
  public function getSecurityType()
  {
    return $this->securityType;
  }
}


class_alias(ServingContext::class, 'Google_Service_AdExchangeBuyerII_ServingContext');
