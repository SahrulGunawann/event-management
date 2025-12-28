<?php


namespace Google\Service\CloudSearch;

class BotInfo extends \Google\Collection
{
  protected $collection_key = 'supportedUses';
  
  public $appAllowlistStatus;
  protected $appIdType = AppId::class;
  protected $appIdDataType = '';
  
  public $botAvatarUrl;
  
  public $botName;
  
  public $description;
  
  public $developerName;
  
  public $marketPlaceBannerUrl;
  
  public $status;
  
  public $supportHomeScreen;
  protected $supportUrlsType = SupportUrls::class;
  protected $supportUrlsDataType = '';
  
  public $supportedUses;
  
  public $uninstallCapability;

  
  public function setAppAllowlistStatus($appAllowlistStatus)
  {
    $this->appAllowlistStatus = $appAllowlistStatus;
  }
  
  public function getAppAllowlistStatus()
  {
    return $this->appAllowlistStatus;
  }
  
  public function setAppId(AppId $appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setBotAvatarUrl($botAvatarUrl)
  {
    $this->botAvatarUrl = $botAvatarUrl;
  }
  
  public function getBotAvatarUrl()
  {
    return $this->botAvatarUrl;
  }
  
  public function setBotName($botName)
  {
    $this->botName = $botName;
  }
  
  public function getBotName()
  {
    return $this->botName;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDeveloperName($developerName)
  {
    $this->developerName = $developerName;
  }
  
  public function getDeveloperName()
  {
    return $this->developerName;
  }
  
  public function setMarketPlaceBannerUrl($marketPlaceBannerUrl)
  {
    $this->marketPlaceBannerUrl = $marketPlaceBannerUrl;
  }
  
  public function getMarketPlaceBannerUrl()
  {
    return $this->marketPlaceBannerUrl;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSupportHomeScreen($supportHomeScreen)
  {
    $this->supportHomeScreen = $supportHomeScreen;
  }
  
  public function getSupportHomeScreen()
  {
    return $this->supportHomeScreen;
  }
  
  public function setSupportUrls(SupportUrls $supportUrls)
  {
    $this->supportUrls = $supportUrls;
  }
  
  public function getSupportUrls()
  {
    return $this->supportUrls;
  }
  
  public function setSupportedUses($supportedUses)
  {
    $this->supportedUses = $supportedUses;
  }
  
  public function getSupportedUses()
  {
    return $this->supportedUses;
  }
  
  public function setUninstallCapability($uninstallCapability)
  {
    $this->uninstallCapability = $uninstallCapability;
  }
  
  public function getUninstallCapability()
  {
    return $this->uninstallCapability;
  }
}


class_alias(BotInfo::class, 'Google_Service_CloudSearch_BotInfo');
