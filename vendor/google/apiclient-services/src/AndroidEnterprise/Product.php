<?php


namespace Google\Service\AndroidEnterprise;

class Product extends \Google\Collection
{
  public const CONTENT_RATING_ratingUnknown = 'ratingUnknown';
  public const CONTENT_RATING_all = 'all';
  public const CONTENT_RATING_preTeen = 'preTeen';
  public const CONTENT_RATING_teen = 'teen';
  public const CONTENT_RATING_mature = 'mature';
  public const DISTRIBUTION_CHANNEL_publicGoogleHosted = 'publicGoogleHosted';
  public const DISTRIBUTION_CHANNEL_privateGoogleHosted = 'privateGoogleHosted';
  public const DISTRIBUTION_CHANNEL_privateSelfHosted = 'privateSelfHosted';
  
  public const PRODUCT_PRICING_unknown = 'unknown';
  
  public const PRODUCT_PRICING_free = 'free';
  
  public const PRODUCT_PRICING_freeWithInAppPurchase = 'freeWithInAppPurchase';
  
  public const PRODUCT_PRICING_paid = 'paid';
  protected $collection_key = 'screenshotUrls';
  protected $appRestrictionsSchemaType = AppRestrictionsSchema::class;
  protected $appRestrictionsSchemaDataType = '';
  protected $appTracksType = TrackInfo::class;
  protected $appTracksDataType = 'array';
  protected $appVersionType = AppVersion::class;
  protected $appVersionDataType = 'array';
  
  public $authorName;
  
  public $availableCountries;
  
  public $availableTracks;
  
  public $category;
  
  public $contentRating;
  
  public $description;
  
  public $detailsUrl;
  
  public $distributionChannel;
  
  public $features;
  
  public $fullDescription;
  
  public $iconUrl;
  
  public $lastUpdatedTimestampMillis;
  
  public $minAndroidSdkVersion;
  protected $permissionsType = ProductPermission::class;
  protected $permissionsDataType = 'array';
  
  public $productId;
  
  public $productPricing;
  
  public $recentChanges;
  
  public $requiresContainerApp;
  
  public $screenshotUrls;
  protected $signingCertificateType = ProductSigningCertificate::class;
  protected $signingCertificateDataType = '';
  
  public $smallIconUrl;
  
  public $title;
  
  public $workDetailsUrl;

  
  public function setAppRestrictionsSchema(AppRestrictionsSchema $appRestrictionsSchema)
  {
    $this->appRestrictionsSchema = $appRestrictionsSchema;
  }
  
  public function getAppRestrictionsSchema()
  {
    return $this->appRestrictionsSchema;
  }
  
  public function setAppTracks($appTracks)
  {
    $this->appTracks = $appTracks;
  }
  
  public function getAppTracks()
  {
    return $this->appTracks;
  }
  
  public function setAppVersion($appVersion)
  {
    $this->appVersion = $appVersion;
  }
  
  public function getAppVersion()
  {
    return $this->appVersion;
  }
  
  public function setAuthorName($authorName)
  {
    $this->authorName = $authorName;
  }
  
  public function getAuthorName()
  {
    return $this->authorName;
  }
  
  public function setAvailableCountries($availableCountries)
  {
    $this->availableCountries = $availableCountries;
  }
  
  public function getAvailableCountries()
  {
    return $this->availableCountries;
  }
  
  public function setAvailableTracks($availableTracks)
  {
    $this->availableTracks = $availableTracks;
  }
  
  public function getAvailableTracks()
  {
    return $this->availableTracks;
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
  
  public function setDetailsUrl($detailsUrl)
  {
    $this->detailsUrl = $detailsUrl;
  }
  
  public function getDetailsUrl()
  {
    return $this->detailsUrl;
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
  
  public function setLastUpdatedTimestampMillis($lastUpdatedTimestampMillis)
  {
    $this->lastUpdatedTimestampMillis = $lastUpdatedTimestampMillis;
  }
  
  public function getLastUpdatedTimestampMillis()
  {
    return $this->lastUpdatedTimestampMillis;
  }
  
  public function setMinAndroidSdkVersion($minAndroidSdkVersion)
  {
    $this->minAndroidSdkVersion = $minAndroidSdkVersion;
  }
  
  public function getMinAndroidSdkVersion()
  {
    return $this->minAndroidSdkVersion;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setProductPricing($productPricing)
  {
    $this->productPricing = $productPricing;
  }
  
  public function getProductPricing()
  {
    return $this->productPricing;
  }
  
  public function setRecentChanges($recentChanges)
  {
    $this->recentChanges = $recentChanges;
  }
  
  public function getRecentChanges()
  {
    return $this->recentChanges;
  }
  
  public function setRequiresContainerApp($requiresContainerApp)
  {
    $this->requiresContainerApp = $requiresContainerApp;
  }
  
  public function getRequiresContainerApp()
  {
    return $this->requiresContainerApp;
  }
  
  public function setScreenshotUrls($screenshotUrls)
  {
    $this->screenshotUrls = $screenshotUrls;
  }
  
  public function getScreenshotUrls()
  {
    return $this->screenshotUrls;
  }
  
  public function setSigningCertificate(ProductSigningCertificate $signingCertificate)
  {
    $this->signingCertificate = $signingCertificate;
  }
  
  public function getSigningCertificate()
  {
    return $this->signingCertificate;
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
  
  public function setWorkDetailsUrl($workDetailsUrl)
  {
    $this->workDetailsUrl = $workDetailsUrl;
  }
  
  public function getWorkDetailsUrl()
  {
    return $this->workDetailsUrl;
  }
}


class_alias(Product::class, 'Google_Service_AndroidEnterprise_Product');
