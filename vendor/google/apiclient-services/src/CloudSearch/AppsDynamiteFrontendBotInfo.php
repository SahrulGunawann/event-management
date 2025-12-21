<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteFrontendBotInfo extends \Google\Collection
{
  protected $collection_key = 'supportedUses';
  protected $appIdType = AppsDynamiteAppId::class;
  protected $appIdDataType = '';
  
  public $botAvatarUrl;
  
  public $botName;
  
  public $description;
  
  public $developerName;
  
  public $marketPlaceBannerUrl;
  
  public $status;
  protected $supportUrlsType = AppsDynamiteFrontendBotInfoSupportUrls::class;
  protected $supportUrlsDataType = '';
  
  public $supportedUses;
  
  public $whitelistStatus;

  
  public function setAppId(AppsDynamiteAppId $appId)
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
  
  public function setSupportUrls(AppsDynamiteFrontendBotInfoSupportUrls $supportUrls)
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
  
  public function setWhitelistStatus($whitelistStatus)
  {
    $this->whitelistStatus = $whitelistStatus;
  }
  
  public function getWhitelistStatus()
  {
    return $this->whitelistStatus;
  }
}


class_alias(AppsDynamiteFrontendBotInfo::class, 'Google_Service_CloudSearch_AppsDynamiteFrontendBotInfo');
