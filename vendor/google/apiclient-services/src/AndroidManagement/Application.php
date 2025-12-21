<?php


namespace Google\Service\AndroidManagement;

class Application extends \Google\Collection
{
  
  public const APP_PRICING_APP_PRICING_UNSPECIFIED = 'APP_PRICING_UNSPECIFIED';
  
  public const APP_PRICING_FREE = 'FREE';
  
  public const APP_PRICING_FREE_WITH_IN_APP_PURCHASE = 'FREE_WITH_IN_APP_PURCHASE';
  
  public const APP_PRICING_PAID = 'PAID';
  
  public const CONTENT_RATING_CONTENT_RATING_UNSPECIFIED = 'CONTENT_RATING_UNSPECIFIED';
  
  public const CONTENT_RATING_THREE_YEARS = 'THREE_YEARS';
  
  public const CONTENT_RATING_SEVEN_YEARS = 'SEVEN_YEARS';
  
  public const CONTENT_RATING_TWELVE_YEARS = 'TWELVE_YEARS';
  
  public const CONTENT_RATING_SIXTEEN_YEARS = 'SIXTEEN_YEARS';
  
  public const CONTENT_RATING_EIGHTEEN_YEARS = 'EIGHTEEN_YEARS';
  
  public const DISTRIBUTION_CHANNEL_DISTRIBUTION_CHANNEL_UNSPECIFIED = 'DISTRIBUTION_CHANNEL_UNSPECIFIED';
  
  public const DISTRIBUTION_CHANNEL_PUBLIC_GOOGLE_HOSTED = 'PUBLIC_GOOGLE_HOSTED';
  
  public const DISTRIBUTION_CHANNEL_PRIVATE_GOOGLE_HOSTED = 'PRIVATE_GOOGLE_HOSTED';
  
  public const DISTRIBUTION_CHANNEL_PRIVATE_SELF_HOSTED = 'PRIVATE_SELF_HOSTED';
  protected $collection_key = 'screenshotUrls';
  
  public $appPricing;
  protected $appTracksType = AppTrackInfo::class;
  protected $appTracksDataType = 'array';
  protected $appVersionsType = AppVersion::class;
  protected $appVersionsDataType = 'array';
  
  public $author;
  
  public $availableCountries;
  
  public $category;
  
  public $contentRating;
  
  public $description;
  
  public $distributionChannel;
  
  public $features;
  
  public $fullDescription;
  
  public $iconUrl;
  protected $managedPropertiesType = ManagedProperty::class;
  protected $managedPropertiesDataType = 'array';
  
  public $minAndroidSdkVersion;
  
  public $name;
  protected $permissionsType = ApplicationPermission::class;
  protected $permissionsDataType = 'array';
  
  public $playStoreUrl;
  
  public $recentChanges;
  
  public $screenshotUrls;
  
  public $smallIconUrl;
  
  public $title;
  
  public $updateTime;

  
  public function setAppPricing($appPricing)
  {
    $this->appPricing = $appPricing;
  }
  
  public function getAppPricing()
  {
    return $this->appPricing;
  }
  
  public function setAppTracks($appTracks)
  {
    $this->appTracks = $appTracks;
  }
  
  public function getAppTracks()
  {
    return $this->appTracks;
  }
  
  public function setAppVersions($appVersions)
  {
    $this->appVersions = $appVersions;
  }
  
  public function getAppVersions()
  {
    return $this->appVersions;
  }
  
  public function setAuthor($author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setAvailableCountries($availableCountries)
  {
    $this->availableCountries = $availableCountries;
  }
  
  public function getAvailableCountries()
  {
    return $this->availableCountries;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setContentRating($contentRating)
  {
    $this->contentRating = $contentRating;
  }
  
  public function getContentRating()
  {
    return $this->contentRating;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDistributionChannel($distributionChannel)
  {
    $this->distributionChannel = $distributionChannel;
  }
  
  public function getDistributionChannel()
  {
    return $this->distributionChannel;
  }
  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  
  public function setFullDescription($fullDescription)
  {
    $this->fullDescription = $fullDescription;
  }
  
  public function getFullDescription()
  {
    return $this->fullDescription;
  }
  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  
  public function setManagedProperties($managedProperties)
  {
    $this->managedProperties = $managedProperties;
  }
  
  public function getManagedProperties()
  {
    return $this->managedProperties;
  }
  
  public function setMinAndroidSdkVersion($minAndroidSdkVersion)
  {
    $this->minAndroidSdkVersion = $minAndroidSdkVersion;
  }
  
  public function getMinAndroidSdkVersion()
  {
    return $this->minAndroidSdkVersion;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setPlayStoreUrl($playStoreUrl)
  {
    $this->playStoreUrl = $playStoreUrl;
  }
  
  public function getPlayStoreUrl()
  {
    return $this->playStoreUrl;
  }
  
  public function setRecentChanges($recentChanges)
  {
    $this->recentChanges = $recentChanges;
  }
  
  public function getRecentChanges()
  {
    return $this->recentChanges;
  }
  
  public function setScreenshotUrls($screenshotUrls)
  {
    $this->screenshotUrls = $screenshotUrls;
  }
  
  public function getScreenshotUrls()
  {
    return $this->screenshotUrls;
  }
  
  public function setSmallIconUrl($smallIconUrl)
  {
    $this->smallIconUrl = $smallIconUrl;
  }
  
  public function getSmallIconUrl()
  {
    return $this->smallIconUrl;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Application::class, 'Google_Service_AndroidManagement_Application');
