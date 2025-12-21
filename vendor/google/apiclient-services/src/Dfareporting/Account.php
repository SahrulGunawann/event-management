<?php


namespace Google\Service\Dfareporting;

class Account extends \Google\Collection
{
  
  public const ACCOUNT_PROFILE_ACCOUNT_PROFILE_BASIC = 'ACCOUNT_PROFILE_BASIC';
  
  public const ACCOUNT_PROFILE_ACCOUNT_PROFILE_STANDARD = 'ACCOUNT_PROFILE_STANDARD';
  public const ACTIVE_ADS_LIMIT_TIER_ACTIVE_ADS_TIER_40K = 'ACTIVE_ADS_TIER_40K';
  public const ACTIVE_ADS_LIMIT_TIER_ACTIVE_ADS_TIER_75K = 'ACTIVE_ADS_TIER_75K';
  public const ACTIVE_ADS_LIMIT_TIER_ACTIVE_ADS_TIER_100K = 'ACTIVE_ADS_TIER_100K';
  public const ACTIVE_ADS_LIMIT_TIER_ACTIVE_ADS_TIER_200K = 'ACTIVE_ADS_TIER_200K';
  public const ACTIVE_ADS_LIMIT_TIER_ACTIVE_ADS_TIER_300K = 'ACTIVE_ADS_TIER_300K';
  public const ACTIVE_ADS_LIMIT_TIER_ACTIVE_ADS_TIER_500K = 'ACTIVE_ADS_TIER_500K';
  public const ACTIVE_ADS_LIMIT_TIER_ACTIVE_ADS_TIER_750K = 'ACTIVE_ADS_TIER_750K';
  public const ACTIVE_ADS_LIMIT_TIER_ACTIVE_ADS_TIER_1M = 'ACTIVE_ADS_TIER_1M';
  protected $collection_key = 'availablePermissionIds';
  
  public $accountPermissionIds;
  
  public $accountProfile;
  
  public $active;
  
  public $activeAdsLimitTier;
  
  public $activeViewOptOut;
  
  public $availablePermissionIds;
  
  public $countryId;
  
  public $currencyId;
  
  public $defaultCreativeSizeId;
  
  public $description;
  
  public $id;
  
  public $kind;
  
  public $locale;
  
  public $maximumImageSize;
  
  public $name;
  
  public $nielsenOcrEnabled;
  protected $reportsConfigurationType = ReportsConfiguration::class;
  protected $reportsConfigurationDataType = '';
  
  public $shareReportsWithTwitter;
  
  public $teaserSizeLimit;

  
  public function setAccountPermissionIds($accountPermissionIds)
  {
    $this->accountPermissionIds = $accountPermissionIds;
  }
  
  public function getAccountPermissionIds()
  {
    return $this->accountPermissionIds;
  }
  
  public function setAccountProfile($accountProfile)
  {
    $this->accountProfile = $accountProfile;
  }
  
  public function getAccountProfile()
  {
    return $this->accountProfile;
  }
  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setActiveAdsLimitTier($activeAdsLimitTier)
  {
    $this->activeAdsLimitTier = $activeAdsLimitTier;
  }
  
  public function getActiveAdsLimitTier()
  {
    return $this->activeAdsLimitTier;
  }
  
  public function setActiveViewOptOut($activeViewOptOut)
  {
    $this->activeViewOptOut = $activeViewOptOut;
  }
  
  public function getActiveViewOptOut()
  {
    return $this->activeViewOptOut;
  }
  
  public function setAvailablePermissionIds($availablePermissionIds)
  {
    $this->availablePermissionIds = $availablePermissionIds;
  }
  
  public function getAvailablePermissionIds()
  {
    return $this->availablePermissionIds;
  }
  
  public function setCountryId($countryId)
  {
    $this->countryId = $countryId;
  }
  
  public function getCountryId()
  {
    return $this->countryId;
  }
  
  public function setCurrencyId($currencyId)
  {
    $this->currencyId = $currencyId;
  }
  
  public function getCurrencyId()
  {
    return $this->currencyId;
  }
  
  public function setDefaultCreativeSizeId($defaultCreativeSizeId)
  {
    $this->defaultCreativeSizeId = $defaultCreativeSizeId;
  }
  
  public function getDefaultCreativeSizeId()
  {
    return $this->defaultCreativeSizeId;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
  }
  
  public function setMaximumImageSize($maximumImageSize)
  {
    $this->maximumImageSize = $maximumImageSize;
  }
  
  public function getMaximumImageSize()
  {
    return $this->maximumImageSize;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNielsenOcrEnabled($nielsenOcrEnabled)
  {
    $this->nielsenOcrEnabled = $nielsenOcrEnabled;
  }
  
  public function getNielsenOcrEnabled()
  {
    return $this->nielsenOcrEnabled;
  }
  
  public function setReportsConfiguration(ReportsConfiguration $reportsConfiguration)
  {
    $this->reportsConfiguration = $reportsConfiguration;
  }
  
  public function getReportsConfiguration()
  {
    return $this->reportsConfiguration;
  }
  
  public function setShareReportsWithTwitter($shareReportsWithTwitter)
  {
    $this->shareReportsWithTwitter = $shareReportsWithTwitter;
  }
  
  public function getShareReportsWithTwitter()
  {
    return $this->shareReportsWithTwitter;
  }
  
  public function setTeaserSizeLimit($teaserSizeLimit)
  {
    $this->teaserSizeLimit = $teaserSizeLimit;
  }
  
  public function getTeaserSizeLimit()
  {
    return $this->teaserSizeLimit;
  }
}


class_alias(Account::class, 'Google_Service_Dfareporting_Account');
