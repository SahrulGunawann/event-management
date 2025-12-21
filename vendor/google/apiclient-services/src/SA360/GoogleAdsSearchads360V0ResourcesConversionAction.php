<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesConversionAction extends \Google\Model
{
  
  public const CATEGORY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CATEGORY_UNKNOWN = 'UNKNOWN';
  
  public const CATEGORY_DEFAULT = 'DEFAULT';
  
  public const CATEGORY_PAGE_VIEW = 'PAGE_VIEW';
  
  public const CATEGORY_PURCHASE = 'PURCHASE';
  
  public const CATEGORY_SIGNUP = 'SIGNUP';
  
  public const CATEGORY_LEAD = 'LEAD';
  
  public const CATEGORY_DOWNLOAD = 'DOWNLOAD';
  
  public const CATEGORY_ADD_TO_CART = 'ADD_TO_CART';
  
  public const CATEGORY_BEGIN_CHECKOUT = 'BEGIN_CHECKOUT';
  
  public const CATEGORY_SUBSCRIBE_PAID = 'SUBSCRIBE_PAID';
  
  public const CATEGORY_PHONE_CALL_LEAD = 'PHONE_CALL_LEAD';
  
  public const CATEGORY_IMPORTED_LEAD = 'IMPORTED_LEAD';
  
  public const CATEGORY_SUBMIT_LEAD_FORM = 'SUBMIT_LEAD_FORM';
  
  public const CATEGORY_BOOK_APPOINTMENT = 'BOOK_APPOINTMENT';
  
  public const CATEGORY_REQUEST_QUOTE = 'REQUEST_QUOTE';
  
  public const CATEGORY_GET_DIRECTIONS = 'GET_DIRECTIONS';
  
  public const CATEGORY_OUTBOUND_CLICK = 'OUTBOUND_CLICK';
  
  public const CATEGORY_CONTACT = 'CONTACT';
  
  public const CATEGORY_ENGAGEMENT = 'ENGAGEMENT';
  
  public const CATEGORY_STORE_VISIT = 'STORE_VISIT';
  
  public const CATEGORY_STORE_SALE = 'STORE_SALE';
  
  public const CATEGORY_QUALIFIED_LEAD = 'QUALIFIED_LEAD';
  
  public const CATEGORY_CONVERTED_LEAD = 'CONVERTED_LEAD';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_REMOVED = 'REMOVED';
  
  public const STATUS_HIDDEN = 'HIDDEN';
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_AD_CALL = 'AD_CALL';
  
  public const TYPE_CLICK_TO_CALL = 'CLICK_TO_CALL';
  
  public const TYPE_GOOGLE_PLAY_DOWNLOAD = 'GOOGLE_PLAY_DOWNLOAD';
  
  public const TYPE_GOOGLE_PLAY_IN_APP_PURCHASE = 'GOOGLE_PLAY_IN_APP_PURCHASE';
  
  public const TYPE_UPLOAD_CALLS = 'UPLOAD_CALLS';
  
  public const TYPE_UPLOAD_CLICKS = 'UPLOAD_CLICKS';
  
  public const TYPE_WEBPAGE = 'WEBPAGE';
  
  public const TYPE_WEBSITE_CALL = 'WEBSITE_CALL';
  
  public const TYPE_STORE_SALES_DIRECT_UPLOAD = 'STORE_SALES_DIRECT_UPLOAD';
  
  public const TYPE_STORE_SALES = 'STORE_SALES';
  
  public const TYPE_FIREBASE_ANDROID_FIRST_OPEN = 'FIREBASE_ANDROID_FIRST_OPEN';
  
  public const TYPE_FIREBASE_ANDROID_IN_APP_PURCHASE = 'FIREBASE_ANDROID_IN_APP_PURCHASE';
  
  public const TYPE_FIREBASE_ANDROID_CUSTOM = 'FIREBASE_ANDROID_CUSTOM';
  
  public const TYPE_FIREBASE_IOS_FIRST_OPEN = 'FIREBASE_IOS_FIRST_OPEN';
  
  public const TYPE_FIREBASE_IOS_IN_APP_PURCHASE = 'FIREBASE_IOS_IN_APP_PURCHASE';
  
  public const TYPE_FIREBASE_IOS_CUSTOM = 'FIREBASE_IOS_CUSTOM';
  
  public const TYPE_THIRD_PARTY_APP_ANALYTICS_ANDROID_FIRST_OPEN = 'THIRD_PARTY_APP_ANALYTICS_ANDROID_FIRST_OPEN';
  
  public const TYPE_THIRD_PARTY_APP_ANALYTICS_ANDROID_IN_APP_PURCHASE = 'THIRD_PARTY_APP_ANALYTICS_ANDROID_IN_APP_PURCHASE';
  
  public const TYPE_THIRD_PARTY_APP_ANALYTICS_ANDROID_CUSTOM = 'THIRD_PARTY_APP_ANALYTICS_ANDROID_CUSTOM';
  
  public const TYPE_THIRD_PARTY_APP_ANALYTICS_IOS_FIRST_OPEN = 'THIRD_PARTY_APP_ANALYTICS_IOS_FIRST_OPEN';
  
  public const TYPE_THIRD_PARTY_APP_ANALYTICS_IOS_IN_APP_PURCHASE = 'THIRD_PARTY_APP_ANALYTICS_IOS_IN_APP_PURCHASE';
  
  public const TYPE_THIRD_PARTY_APP_ANALYTICS_IOS_CUSTOM = 'THIRD_PARTY_APP_ANALYTICS_IOS_CUSTOM';
  
  public const TYPE_ANDROID_APP_PRE_REGISTRATION = 'ANDROID_APP_PRE_REGISTRATION';
  
  public const TYPE_ANDROID_INSTALLS_ALL_OTHER_APPS = 'ANDROID_INSTALLS_ALL_OTHER_APPS';
  
  public const TYPE_FLOODLIGHT_ACTION = 'FLOODLIGHT_ACTION';
  
  public const TYPE_FLOODLIGHT_TRANSACTION = 'FLOODLIGHT_TRANSACTION';
  
  public const TYPE_GOOGLE_HOSTED = 'GOOGLE_HOSTED';
  
  public const TYPE_LEAD_FORM_SUBMIT = 'LEAD_FORM_SUBMIT';
  
  public const TYPE_SALESFORCE = 'SALESFORCE';
  
  public const TYPE_SEARCH_ADS_360 = 'SEARCH_ADS_360';
  
  public const TYPE_SMART_CAMPAIGN_AD_CLICKS_TO_CALL = 'SMART_CAMPAIGN_AD_CLICKS_TO_CALL';
  
  public const TYPE_SMART_CAMPAIGN_MAP_CLICKS_TO_CALL = 'SMART_CAMPAIGN_MAP_CLICKS_TO_CALL';
  
  public const TYPE_SMART_CAMPAIGN_MAP_DIRECTIONS = 'SMART_CAMPAIGN_MAP_DIRECTIONS';
  
  public const TYPE_SMART_CAMPAIGN_TRACKED_CALLS = 'SMART_CAMPAIGN_TRACKED_CALLS';
  
  public const TYPE_STORE_VISITS = 'STORE_VISITS';
  
  public const TYPE_WEBPAGE_CODELESS = 'WEBPAGE_CODELESS';
  
  public const TYPE_UNIVERSAL_ANALYTICS_GOAL = 'UNIVERSAL_ANALYTICS_GOAL';
  
  public const TYPE_UNIVERSAL_ANALYTICS_TRANSACTION = 'UNIVERSAL_ANALYTICS_TRANSACTION';
  
  public const TYPE_GOOGLE_ANALYTICS_4_CUSTOM = 'GOOGLE_ANALYTICS_4_CUSTOM';
  
  public const TYPE_GOOGLE_ANALYTICS_4_PURCHASE = 'GOOGLE_ANALYTICS_4_PURCHASE';
  
  public $appId;
  protected $attributionModelSettingsType = GoogleAdsSearchads360V0ResourcesConversionActionAttributionModelSettings::class;
  protected $attributionModelSettingsDataType = '';
  
  public $category;
  
  public $clickThroughLookbackWindowDays;
  
  public $creationTime;
  protected $floodlightSettingsType = GoogleAdsSearchads360V0ResourcesConversionActionFloodlightSettings::class;
  protected $floodlightSettingsDataType = '';
  
  public $id;
  
  public $includeInClientAccountConversionsMetric;
  
  public $includeInConversionsMetric;
  
  public $name;
  
  public $ownerCustomer;
  
  public $primaryForGoal;
  
  public $resourceName;
  
  public $status;
  
  public $type;
  protected $valueSettingsType = GoogleAdsSearchads360V0ResourcesConversionActionValueSettings::class;
  protected $valueSettingsDataType = '';

  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAttributionModelSettings(GoogleAdsSearchads360V0ResourcesConversionActionAttributionModelSettings $attributionModelSettings)
  {
    $this->attributionModelSettings = $attributionModelSettings;
  }
  
  public function getAttributionModelSettings()
  {
    return $this->attributionModelSettings;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setClickThroughLookbackWindowDays($clickThroughLookbackWindowDays)
  {
    $this->clickThroughLookbackWindowDays = $clickThroughLookbackWindowDays;
  }
  
  public function getClickThroughLookbackWindowDays()
  {
    return $this->clickThroughLookbackWindowDays;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setFloodlightSettings(GoogleAdsSearchads360V0ResourcesConversionActionFloodlightSettings $floodlightSettings)
  {
    $this->floodlightSettings = $floodlightSettings;
  }
  
  public function getFloodlightSettings()
  {
    return $this->floodlightSettings;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIncludeInClientAccountConversionsMetric($includeInClientAccountConversionsMetric)
  {
    $this->includeInClientAccountConversionsMetric = $includeInClientAccountConversionsMetric;
  }
  
  public function getIncludeInClientAccountConversionsMetric()
  {
    return $this->includeInClientAccountConversionsMetric;
  }
  
  public function setIncludeInConversionsMetric($includeInConversionsMetric)
  {
    $this->includeInConversionsMetric = $includeInConversionsMetric;
  }
  
  public function getIncludeInConversionsMetric()
  {
    return $this->includeInConversionsMetric;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOwnerCustomer($ownerCustomer)
  {
    $this->ownerCustomer = $ownerCustomer;
  }
  
  public function getOwnerCustomer()
  {
    return $this->ownerCustomer;
  }
  
  public function setPrimaryForGoal($primaryForGoal)
  {
    $this->primaryForGoal = $primaryForGoal;
  }
  
  public function getPrimaryForGoal()
  {
    return $this->primaryForGoal;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValueSettings(GoogleAdsSearchads360V0ResourcesConversionActionValueSettings $valueSettings)
  {
    $this->valueSettings = $valueSettings;
  }
  
  public function getValueSettings()
  {
    return $this->valueSettings;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesConversionAction::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesConversionAction');
