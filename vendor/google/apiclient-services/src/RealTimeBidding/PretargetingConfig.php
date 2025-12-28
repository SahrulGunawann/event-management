<?php


namespace Google\Service\RealTimeBidding;

class PretargetingConfig extends \Google\Collection
{
  
  public const INTERSTITIAL_TARGETING_INTERSTITIAL_TARGETING_UNSPECIFIED = 'INTERSTITIAL_TARGETING_UNSPECIFIED';
  
  public const INTERSTITIAL_TARGETING_ONLY_INTERSTITIAL_REQUESTS = 'ONLY_INTERSTITIAL_REQUESTS';
  
  public const INTERSTITIAL_TARGETING_ONLY_NON_INTERSTITIAL_REQUESTS = 'ONLY_NON_INTERSTITIAL_REQUESTS';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  protected $collection_key = 'invalidGeoIds';
  
  public $allowedUserTargetingModes;
  protected $appTargetingType = AppTargeting::class;
  protected $appTargetingDataType = '';
  
  public $billingId;
  
  public $displayName;
  
  public $excludedContentLabelIds;
  protected $geoTargetingType = NumericTargetingDimension::class;
  protected $geoTargetingDataType = '';
  protected $includedCreativeDimensionsType = CreativeDimensions::class;
  protected $includedCreativeDimensionsDataType = 'array';
  
  public $includedEnvironments;
  
  public $includedFormats;
  
  public $includedLanguages;
  
  public $includedMobileOperatingSystemIds;
  
  public $includedPlatforms;
  
  public $includedUserIdTypes;
  
  public $interstitialTargeting;
  
  public $invalidGeoIds;
  
  public $maximumQps;
  
  public $minimumViewabilityDecile;
  
  public $name;
  protected $publisherTargetingType = StringTargetingDimension::class;
  protected $publisherTargetingDataType = '';
  
  public $state;
  protected $userListTargetingType = NumericTargetingDimension::class;
  protected $userListTargetingDataType = '';
  protected $verticalTargetingType = NumericTargetingDimension::class;
  protected $verticalTargetingDataType = '';
  protected $webTargetingType = StringTargetingDimension::class;
  protected $webTargetingDataType = '';

  
  public function setAllowedUserTargetingModes($allowedUserTargetingModes)
  {
    $this->allowedUserTargetingModes = $allowedUserTargetingModes;
  }
  
  public function getAllowedUserTargetingModes()
  {
    return $this->allowedUserTargetingModes;
  }
  
  public function setAppTargeting(AppTargeting $appTargeting)
  {
    $this->appTargeting = $appTargeting;
  }
  
  public function getAppTargeting()
  {
    return $this->appTargeting;
  }
  
  public function setBillingId($billingId)
  {
    $this->billingId = $billingId;
  }
  
  public function getBillingId()
  {
    return $this->billingId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExcludedContentLabelIds($excludedContentLabelIds)
  {
    $this->excludedContentLabelIds = $excludedContentLabelIds;
  }
  
  public function getExcludedContentLabelIds()
  {
    return $this->excludedContentLabelIds;
  }
  
  public function setGeoTargeting(NumericTargetingDimension $geoTargeting)
  {
    $this->geoTargeting = $geoTargeting;
  }
  
  public function getGeoTargeting()
  {
    return $this->geoTargeting;
  }
  
  public function setIncludedCreativeDimensions($includedCreativeDimensions)
  {
    $this->includedCreativeDimensions = $includedCreativeDimensions;
  }
  
  public function getIncludedCreativeDimensions()
  {
    return $this->includedCreativeDimensions;
  }
  
  public function setIncludedEnvironments($includedEnvironments)
  {
    $this->includedEnvironments = $includedEnvironments;
  }
  
  public function getIncludedEnvironments()
  {
    return $this->includedEnvironments;
  }
  
  public function setIncludedFormats($includedFormats)
  {
    $this->includedFormats = $includedFormats;
  }
  
  public function getIncludedFormats()
  {
    return $this->includedFormats;
  }
  
  public function setIncludedLanguages($includedLanguages)
  {
    $this->includedLanguages = $includedLanguages;
  }
  
  public function getIncludedLanguages()
  {
    return $this->includedLanguages;
  }
  
  public function setIncludedMobileOperatingSystemIds($includedMobileOperatingSystemIds)
  {
    $this->includedMobileOperatingSystemIds = $includedMobileOperatingSystemIds;
  }
  
  public function getIncludedMobileOperatingSystemIds()
  {
    return $this->includedMobileOperatingSystemIds;
  }
  
  public function setIncludedPlatforms($includedPlatforms)
  {
    $this->includedPlatforms = $includedPlatforms;
  }
  
  public function getIncludedPlatforms()
  {
    return $this->includedPlatforms;
  }
  
  public function setIncludedUserIdTypes($includedUserIdTypes)
  {
    $this->includedUserIdTypes = $includedUserIdTypes;
  }
  
  public function getIncludedUserIdTypes()
  {
    return $this->includedUserIdTypes;
  }
  
  public function setInterstitialTargeting($interstitialTargeting)
  {
    $this->interstitialTargeting = $interstitialTargeting;
  }
  
  public function getInterstitialTargeting()
  {
    return $this->interstitialTargeting;
  }
  
  public function setInvalidGeoIds($invalidGeoIds)
  {
    $this->invalidGeoIds = $invalidGeoIds;
  }
  
  public function getInvalidGeoIds()
  {
    return $this->invalidGeoIds;
  }
  
  public function setMaximumQps($maximumQps)
  {
    $this->maximumQps = $maximumQps;
  }
  
  public function getMaximumQps()
  {
    return $this->maximumQps;
  }
  
  public function setMinimumViewabilityDecile($minimumViewabilityDecile)
  {
    $this->minimumViewabilityDecile = $minimumViewabilityDecile;
  }
  
  public function getMinimumViewabilityDecile()
  {
    return $this->minimumViewabilityDecile;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPublisherTargeting(StringTargetingDimension $publisherTargeting)
  {
    $this->publisherTargeting = $publisherTargeting;
  }
  
  public function getPublisherTargeting()
  {
    return $this->publisherTargeting;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUserListTargeting(NumericTargetingDimension $userListTargeting)
  {
    $this->userListTargeting = $userListTargeting;
  }
  
  public function getUserListTargeting()
  {
    return $this->userListTargeting;
  }
  
  public function setVerticalTargeting(NumericTargetingDimension $verticalTargeting)
  {
    $this->verticalTargeting = $verticalTargeting;
  }
  
  public function getVerticalTargeting()
  {
    return $this->verticalTargeting;
  }
  
  public function setWebTargeting(StringTargetingDimension $webTargeting)
  {
    $this->webTargeting = $webTargeting;
  }
  
  public function getWebTargeting()
  {
    return $this->webTargeting;
  }
}


class_alias(PretargetingConfig::class, 'Google_Service_RealTimeBidding_PretargetingConfig');
