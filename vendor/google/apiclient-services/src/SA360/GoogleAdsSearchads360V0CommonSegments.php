<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonSegments extends \Google\Collection
{
  
  public const AD_NETWORK_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const AD_NETWORK_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const AD_NETWORK_TYPE_SEARCH = 'SEARCH';
  
  public const AD_NETWORK_TYPE_SEARCH_PARTNERS = 'SEARCH_PARTNERS';
  
  public const AD_NETWORK_TYPE_CONTENT = 'CONTENT';
  
  public const AD_NETWORK_TYPE_YOUTUBE_SEARCH = 'YOUTUBE_SEARCH';
  
  public const AD_NETWORK_TYPE_YOUTUBE_WATCH = 'YOUTUBE_WATCH';
  
  public const AD_NETWORK_TYPE_MIXED = 'MIXED';
  
  public const CONVERSION_ACTION_CATEGORY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CONVERSION_ACTION_CATEGORY_UNKNOWN = 'UNKNOWN';
  
  public const CONVERSION_ACTION_CATEGORY_DEFAULT = 'DEFAULT';
  
  public const CONVERSION_ACTION_CATEGORY_PAGE_VIEW = 'PAGE_VIEW';
  
  public const CONVERSION_ACTION_CATEGORY_PURCHASE = 'PURCHASE';
  
  public const CONVERSION_ACTION_CATEGORY_SIGNUP = 'SIGNUP';
  
  public const CONVERSION_ACTION_CATEGORY_LEAD = 'LEAD';
  
  public const CONVERSION_ACTION_CATEGORY_DOWNLOAD = 'DOWNLOAD';
  
  public const CONVERSION_ACTION_CATEGORY_ADD_TO_CART = 'ADD_TO_CART';
  
  public const CONVERSION_ACTION_CATEGORY_BEGIN_CHECKOUT = 'BEGIN_CHECKOUT';
  
  public const CONVERSION_ACTION_CATEGORY_SUBSCRIBE_PAID = 'SUBSCRIBE_PAID';
  
  public const CONVERSION_ACTION_CATEGORY_PHONE_CALL_LEAD = 'PHONE_CALL_LEAD';
  
  public const CONVERSION_ACTION_CATEGORY_IMPORTED_LEAD = 'IMPORTED_LEAD';
  
  public const CONVERSION_ACTION_CATEGORY_SUBMIT_LEAD_FORM = 'SUBMIT_LEAD_FORM';
  
  public const CONVERSION_ACTION_CATEGORY_BOOK_APPOINTMENT = 'BOOK_APPOINTMENT';
  
  public const CONVERSION_ACTION_CATEGORY_REQUEST_QUOTE = 'REQUEST_QUOTE';
  
  public const CONVERSION_ACTION_CATEGORY_GET_DIRECTIONS = 'GET_DIRECTIONS';
  
  public const CONVERSION_ACTION_CATEGORY_OUTBOUND_CLICK = 'OUTBOUND_CLICK';
  
  public const CONVERSION_ACTION_CATEGORY_CONTACT = 'CONTACT';
  
  public const CONVERSION_ACTION_CATEGORY_ENGAGEMENT = 'ENGAGEMENT';
  
  public const CONVERSION_ACTION_CATEGORY_STORE_VISIT = 'STORE_VISIT';
  
  public const CONVERSION_ACTION_CATEGORY_STORE_SALE = 'STORE_SALE';
  
  public const CONVERSION_ACTION_CATEGORY_QUALIFIED_LEAD = 'QUALIFIED_LEAD';
  
  public const CONVERSION_ACTION_CATEGORY_CONVERTED_LEAD = 'CONVERTED_LEAD';
  
  public const DAY_OF_WEEK_UNSPECIFIED = 'UNSPECIFIED';
  
  public const DAY_OF_WEEK_UNKNOWN = 'UNKNOWN';
  
  public const DAY_OF_WEEK_MONDAY = 'MONDAY';
  
  public const DAY_OF_WEEK_TUESDAY = 'TUESDAY';
  
  public const DAY_OF_WEEK_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_OF_WEEK_THURSDAY = 'THURSDAY';
  
  public const DAY_OF_WEEK_FRIDAY = 'FRIDAY';
  
  public const DAY_OF_WEEK_SATURDAY = 'SATURDAY';
  
  public const DAY_OF_WEEK_SUNDAY = 'SUNDAY';
  
  public const DEVICE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const DEVICE_UNKNOWN = 'UNKNOWN';
  
  public const DEVICE_MOBILE = 'MOBILE';
  
  public const DEVICE_TABLET = 'TABLET';
  
  public const DEVICE_DESKTOP = 'DESKTOP';
  
  public const DEVICE_CONNECTED_TV = 'CONNECTED_TV';
  
  public const DEVICE_OTHER = 'OTHER';
  
  public const PRODUCT_CHANNEL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const PRODUCT_CHANNEL_UNKNOWN = 'UNKNOWN';
  
  public const PRODUCT_CHANNEL_ONLINE = 'ONLINE';
  
  public const PRODUCT_CHANNEL_LOCAL = 'LOCAL';
  
  public const PRODUCT_CHANNEL_EXCLUSIVITY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const PRODUCT_CHANNEL_EXCLUSIVITY_UNKNOWN = 'UNKNOWN';
  
  public const PRODUCT_CHANNEL_EXCLUSIVITY_SINGLE_CHANNEL = 'SINGLE_CHANNEL';
  
  public const PRODUCT_CHANNEL_EXCLUSIVITY_MULTI_CHANNEL = 'MULTI_CHANNEL';
  
  public const PRODUCT_CONDITION_UNSPECIFIED = 'UNSPECIFIED';
  
  public const PRODUCT_CONDITION_UNKNOWN = 'UNKNOWN';
  
  public const PRODUCT_CONDITION_OLD = 'OLD';
  
  public const PRODUCT_CONDITION_NEW = 'NEW';
  
  public const PRODUCT_CONDITION_REFURBISHED = 'REFURBISHED';
  
  public const PRODUCT_CONDITION_USED = 'USED';
  
  public const PRODUCT_SOLD_CONDITION_UNSPECIFIED = 'UNSPECIFIED';
  
  public const PRODUCT_SOLD_CONDITION_UNKNOWN = 'UNKNOWN';
  
  public const PRODUCT_SOLD_CONDITION_OLD = 'OLD';
  
  public const PRODUCT_SOLD_CONDITION_NEW = 'NEW';
  
  public const PRODUCT_SOLD_CONDITION_REFURBISHED = 'REFURBISHED';
  
  public const PRODUCT_SOLD_CONDITION_USED = 'USED';
  protected $collection_key = 'rawEventConversionDimensions';
  
  public $adNetworkType;
  protected $assetInteractionTargetType = GoogleAdsSearchads360V0CommonAssetInteractionTarget::class;
  protected $assetInteractionTargetDataType = '';
  
  public $conversionAction;
  
  public $conversionActionCategory;
  
  public $conversionActionName;
  protected $conversionCustomDimensionsType = GoogleAdsSearchads360V0CommonValue::class;
  protected $conversionCustomDimensionsDataType = 'array';
  
  public $date;
  
  public $dayOfWeek;
  
  public $device;
  
  public $geoTargetCity;
  
  public $geoTargetCountry;
  
  public $geoTargetMetro;
  
  public $geoTargetPostalCode;
  
  public $geoTargetRegion;
  
  public $hour;
  protected $keywordType = GoogleAdsSearchads360V0CommonKeyword::class;
  protected $keywordDataType = '';
  
  public $month;
  
  public $productBiddingCategoryLevel1;
  
  public $productBiddingCategoryLevel2;
  
  public $productBiddingCategoryLevel3;
  
  public $productBiddingCategoryLevel4;
  
  public $productBiddingCategoryLevel5;
  
  public $productBrand;
  
  public $productChannel;
  
  public $productChannelExclusivity;
  
  public $productCondition;
  
  public $productCountry;
  
  public $productCustomAttribute0;
  
  public $productCustomAttribute1;
  
  public $productCustomAttribute2;
  
  public $productCustomAttribute3;
  
  public $productCustomAttribute4;
  
  public $productItemId;
  
  public $productLanguage;
  
  public $productSoldBiddingCategoryLevel1;
  
  public $productSoldBiddingCategoryLevel2;
  
  public $productSoldBiddingCategoryLevel3;
  
  public $productSoldBiddingCategoryLevel4;
  
  public $productSoldBiddingCategoryLevel5;
  
  public $productSoldBrand;
  
  public $productSoldCondition;
  
  public $productSoldCustomAttribute0;
  
  public $productSoldCustomAttribute1;
  
  public $productSoldCustomAttribute2;
  
  public $productSoldCustomAttribute3;
  
  public $productSoldCustomAttribute4;
  
  public $productSoldItemId;
  
  public $productSoldTitle;
  
  public $productSoldTypeL1;
  
  public $productSoldTypeL2;
  
  public $productSoldTypeL3;
  
  public $productSoldTypeL4;
  
  public $productSoldTypeL5;
  
  public $productStoreId;
  
  public $productTitle;
  
  public $productTypeL1;
  
  public $productTypeL2;
  
  public $productTypeL3;
  
  public $productTypeL4;
  
  public $productTypeL5;
  
  public $quarter;
  protected $rawEventConversionDimensionsType = GoogleAdsSearchads360V0CommonValue::class;
  protected $rawEventConversionDimensionsDataType = 'array';
  
  public $week;
  
  public $year;

  
  public function setAdNetworkType($adNetworkType)
  {
    $this->adNetworkType = $adNetworkType;
  }
  
  public function getAdNetworkType()
  {
    return $this->adNetworkType;
  }
  
  public function setAssetInteractionTarget(GoogleAdsSearchads360V0CommonAssetInteractionTarget $assetInteractionTarget)
  {
    $this->assetInteractionTarget = $assetInteractionTarget;
  }
  
  public function getAssetInteractionTarget()
  {
    return $this->assetInteractionTarget;
  }
  
  public function setConversionAction($conversionAction)
  {
    $this->conversionAction = $conversionAction;
  }
  
  public function getConversionAction()
  {
    return $this->conversionAction;
  }
  
  public function setConversionActionCategory($conversionActionCategory)
  {
    $this->conversionActionCategory = $conversionActionCategory;
  }
  
  public function getConversionActionCategory()
  {
    return $this->conversionActionCategory;
  }
  
  public function setConversionActionName($conversionActionName)
  {
    $this->conversionActionName = $conversionActionName;
  }
  
  public function getConversionActionName()
  {
    return $this->conversionActionName;
  }
  
  public function setConversionCustomDimensions($conversionCustomDimensions)
  {
    $this->conversionCustomDimensions = $conversionCustomDimensions;
  }
  
  public function getConversionCustomDimensions()
  {
    return $this->conversionCustomDimensions;
  }
  
  public function setDate($date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setDayOfWeek($dayOfWeek)
  {
    $this->dayOfWeek = $dayOfWeek;
  }
  
  public function getDayOfWeek()
  {
    return $this->dayOfWeek;
  }
  
  public function setDevice($device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
  
  public function setGeoTargetCity($geoTargetCity)
  {
    $this->geoTargetCity = $geoTargetCity;
  }
  
  public function getGeoTargetCity()
  {
    return $this->geoTargetCity;
  }
  
  public function setGeoTargetCountry($geoTargetCountry)
  {
    $this->geoTargetCountry = $geoTargetCountry;
  }
  
  public function getGeoTargetCountry()
  {
    return $this->geoTargetCountry;
  }
  
  public function setGeoTargetMetro($geoTargetMetro)
  {
    $this->geoTargetMetro = $geoTargetMetro;
  }
  
  public function getGeoTargetMetro()
  {
    return $this->geoTargetMetro;
  }
  
  public function setGeoTargetPostalCode($geoTargetPostalCode)
  {
    $this->geoTargetPostalCode = $geoTargetPostalCode;
  }
  
  public function getGeoTargetPostalCode()
  {
    return $this->geoTargetPostalCode;
  }
  
  public function setGeoTargetRegion($geoTargetRegion)
  {
    $this->geoTargetRegion = $geoTargetRegion;
  }
  
  public function getGeoTargetRegion()
  {
    return $this->geoTargetRegion;
  }
  
  public function setHour($hour)
  {
    $this->hour = $hour;
  }
  
  public function getHour()
  {
    return $this->hour;
  }
  
  public function setKeyword(GoogleAdsSearchads360V0CommonKeyword $keyword)
  {
    $this->keyword = $keyword;
  }
  
  public function getKeyword()
  {
    return $this->keyword;
  }
  
  public function setMonth($month)
  {
    $this->month = $month;
  }
  
  public function getMonth()
  {
    return $this->month;
  }
  
  public function setProductBiddingCategoryLevel1($productBiddingCategoryLevel1)
  {
    $this->productBiddingCategoryLevel1 = $productBiddingCategoryLevel1;
  }
  
  public function getProductBiddingCategoryLevel1()
  {
    return $this->productBiddingCategoryLevel1;
  }
  
  public function setProductBiddingCategoryLevel2($productBiddingCategoryLevel2)
  {
    $this->productBiddingCategoryLevel2 = $productBiddingCategoryLevel2;
  }
  
  public function getProductBiddingCategoryLevel2()
  {
    return $this->productBiddingCategoryLevel2;
  }
  
  public function setProductBiddingCategoryLevel3($productBiddingCategoryLevel3)
  {
    $this->productBiddingCategoryLevel3 = $productBiddingCategoryLevel3;
  }
  
  public function getProductBiddingCategoryLevel3()
  {
    return $this->productBiddingCategoryLevel3;
  }
  
  public function setProductBiddingCategoryLevel4($productBiddingCategoryLevel4)
  {
    $this->productBiddingCategoryLevel4 = $productBiddingCategoryLevel4;
  }
  
  public function getProductBiddingCategoryLevel4()
  {
    return $this->productBiddingCategoryLevel4;
  }
  
  public function setProductBiddingCategoryLevel5($productBiddingCategoryLevel5)
  {
    $this->productBiddingCategoryLevel5 = $productBiddingCategoryLevel5;
  }
  
  public function getProductBiddingCategoryLevel5()
  {
    return $this->productBiddingCategoryLevel5;
  }
  
  public function setProductBrand($productBrand)
  {
    $this->productBrand = $productBrand;
  }
  
  public function getProductBrand()
  {
    return $this->productBrand;
  }
  
  public function setProductChannel($productChannel)
  {
    $this->productChannel = $productChannel;
  }
  
  public function getProductChannel()
  {
    return $this->productChannel;
  }
  
  public function setProductChannelExclusivity($productChannelExclusivity)
  {
    $this->productChannelExclusivity = $productChannelExclusivity;
  }
  
  public function getProductChannelExclusivity()
  {
    return $this->productChannelExclusivity;
  }
  
  public function setProductCondition($productCondition)
  {
    $this->productCondition = $productCondition;
  }
  
  public function getProductCondition()
  {
    return $this->productCondition;
  }
  
  public function setProductCountry($productCountry)
  {
    $this->productCountry = $productCountry;
  }
  
  public function getProductCountry()
  {
    return $this->productCountry;
  }
  
  public function setProductCustomAttribute0($productCustomAttribute0)
  {
    $this->productCustomAttribute0 = $productCustomAttribute0;
  }
  
  public function getProductCustomAttribute0()
  {
    return $this->productCustomAttribute0;
  }
  
  public function setProductCustomAttribute1($productCustomAttribute1)
  {
    $this->productCustomAttribute1 = $productCustomAttribute1;
  }
  
  public function getProductCustomAttribute1()
  {
    return $this->productCustomAttribute1;
  }
  
  public function setProductCustomAttribute2($productCustomAttribute2)
  {
    $this->productCustomAttribute2 = $productCustomAttribute2;
  }
  
  public function getProductCustomAttribute2()
  {
    return $this->productCustomAttribute2;
  }
  
  public function setProductCustomAttribute3($productCustomAttribute3)
  {
    $this->productCustomAttribute3 = $productCustomAttribute3;
  }
  
  public function getProductCustomAttribute3()
  {
    return $this->productCustomAttribute3;
  }
  
  public function setProductCustomAttribute4($productCustomAttribute4)
  {
    $this->productCustomAttribute4 = $productCustomAttribute4;
  }
  
  public function getProductCustomAttribute4()
  {
    return $this->productCustomAttribute4;
  }
  
  public function setProductItemId($productItemId)
  {
    $this->productItemId = $productItemId;
  }
  
  public function getProductItemId()
  {
    return $this->productItemId;
  }
  
  public function setProductLanguage($productLanguage)
  {
    $this->productLanguage = $productLanguage;
  }
  
  public function getProductLanguage()
  {
    return $this->productLanguage;
  }
  
  public function setProductSoldBiddingCategoryLevel1($productSoldBiddingCategoryLevel1)
  {
    $this->productSoldBiddingCategoryLevel1 = $productSoldBiddingCategoryLevel1;
  }
  
  public function getProductSoldBiddingCategoryLevel1()
  {
    return $this->productSoldBiddingCategoryLevel1;
  }
  
  public function setProductSoldBiddingCategoryLevel2($productSoldBiddingCategoryLevel2)
  {
    $this->productSoldBiddingCategoryLevel2 = $productSoldBiddingCategoryLevel2;
  }
  
  public function getProductSoldBiddingCategoryLevel2()
  {
    return $this->productSoldBiddingCategoryLevel2;
  }
  
  public function setProductSoldBiddingCategoryLevel3($productSoldBiddingCategoryLevel3)
  {
    $this->productSoldBiddingCategoryLevel3 = $productSoldBiddingCategoryLevel3;
  }
  
  public function getProductSoldBiddingCategoryLevel3()
  {
    return $this->productSoldBiddingCategoryLevel3;
  }
  
  public function setProductSoldBiddingCategoryLevel4($productSoldBiddingCategoryLevel4)
  {
    $this->productSoldBiddingCategoryLevel4 = $productSoldBiddingCategoryLevel4;
  }
  
  public function getProductSoldBiddingCategoryLevel4()
  {
    return $this->productSoldBiddingCategoryLevel4;
  }
  
  public function setProductSoldBiddingCategoryLevel5($productSoldBiddingCategoryLevel5)
  {
    $this->productSoldBiddingCategoryLevel5 = $productSoldBiddingCategoryLevel5;
  }
  
  public function getProductSoldBiddingCategoryLevel5()
  {
    return $this->productSoldBiddingCategoryLevel5;
  }
  
  public function setProductSoldBrand($productSoldBrand)
  {
    $this->productSoldBrand = $productSoldBrand;
  }
  
  public function getProductSoldBrand()
  {
    return $this->productSoldBrand;
  }
  
  public function setProductSoldCondition($productSoldCondition)
  {
    $this->productSoldCondition = $productSoldCondition;
  }
  
  public function getProductSoldCondition()
  {
    return $this->productSoldCondition;
  }
  
  public function setProductSoldCustomAttribute0($productSoldCustomAttribute0)
  {
    $this->productSoldCustomAttribute0 = $productSoldCustomAttribute0;
  }
  
  public function getProductSoldCustomAttribute0()
  {
    return $this->productSoldCustomAttribute0;
  }
  
  public function setProductSoldCustomAttribute1($productSoldCustomAttribute1)
  {
    $this->productSoldCustomAttribute1 = $productSoldCustomAttribute1;
  }
  
  public function getProductSoldCustomAttribute1()
  {
    return $this->productSoldCustomAttribute1;
  }
  
  public function setProductSoldCustomAttribute2($productSoldCustomAttribute2)
  {
    $this->productSoldCustomAttribute2 = $productSoldCustomAttribute2;
  }
  
  public function getProductSoldCustomAttribute2()
  {
    return $this->productSoldCustomAttribute2;
  }
  
  public function setProductSoldCustomAttribute3($productSoldCustomAttribute3)
  {
    $this->productSoldCustomAttribute3 = $productSoldCustomAttribute3;
  }
  
  public function getProductSoldCustomAttribute3()
  {
    return $this->productSoldCustomAttribute3;
  }
  
  public function setProductSoldCustomAttribute4($productSoldCustomAttribute4)
  {
    $this->productSoldCustomAttribute4 = $productSoldCustomAttribute4;
  }
  
  public function getProductSoldCustomAttribute4()
  {
    return $this->productSoldCustomAttribute4;
  }
  
  public function setProductSoldItemId($productSoldItemId)
  {
    $this->productSoldItemId = $productSoldItemId;
  }
  
  public function getProductSoldItemId()
  {
    return $this->productSoldItemId;
  }
  
  public function setProductSoldTitle($productSoldTitle)
  {
    $this->productSoldTitle = $productSoldTitle;
  }
  
  public function getProductSoldTitle()
  {
    return $this->productSoldTitle;
  }
  
  public function setProductSoldTypeL1($productSoldTypeL1)
  {
    $this->productSoldTypeL1 = $productSoldTypeL1;
  }
  
  public function getProductSoldTypeL1()
  {
    return $this->productSoldTypeL1;
  }
  
  public function setProductSoldTypeL2($productSoldTypeL2)
  {
    $this->productSoldTypeL2 = $productSoldTypeL2;
  }
  
  public function getProductSoldTypeL2()
  {
    return $this->productSoldTypeL2;
  }
  
  public function setProductSoldTypeL3($productSoldTypeL3)
  {
    $this->productSoldTypeL3 = $productSoldTypeL3;
  }
  
  public function getProductSoldTypeL3()
  {
    return $this->productSoldTypeL3;
  }
  
  public function setProductSoldTypeL4($productSoldTypeL4)
  {
    $this->productSoldTypeL4 = $productSoldTypeL4;
  }
  
  public function getProductSoldTypeL4()
  {
    return $this->productSoldTypeL4;
  }
  
  public function setProductSoldTypeL5($productSoldTypeL5)
  {
    $this->productSoldTypeL5 = $productSoldTypeL5;
  }
  
  public function getProductSoldTypeL5()
  {
    return $this->productSoldTypeL5;
  }
  
  public function setProductStoreId($productStoreId)
  {
    $this->productStoreId = $productStoreId;
  }
  
  public function getProductStoreId()
  {
    return $this->productStoreId;
  }
  
  public function setProductTitle($productTitle)
  {
    $this->productTitle = $productTitle;
  }
  
  public function getProductTitle()
  {
    return $this->productTitle;
  }
  
  public function setProductTypeL1($productTypeL1)
  {
    $this->productTypeL1 = $productTypeL1;
  }
  
  public function getProductTypeL1()
  {
    return $this->productTypeL1;
  }
  
  public function setProductTypeL2($productTypeL2)
  {
    $this->productTypeL2 = $productTypeL2;
  }
  
  public function getProductTypeL2()
  {
    return $this->productTypeL2;
  }
  
  public function setProductTypeL3($productTypeL3)
  {
    $this->productTypeL3 = $productTypeL3;
  }
  
  public function getProductTypeL3()
  {
    return $this->productTypeL3;
  }
  
  public function setProductTypeL4($productTypeL4)
  {
    $this->productTypeL4 = $productTypeL4;
  }
  
  public function getProductTypeL4()
  {
    return $this->productTypeL4;
  }
  
  public function setProductTypeL5($productTypeL5)
  {
    $this->productTypeL5 = $productTypeL5;
  }
  
  public function getProductTypeL5()
  {
    return $this->productTypeL5;
  }
  
  public function setQuarter($quarter)
  {
    $this->quarter = $quarter;
  }
  
  public function getQuarter()
  {
    return $this->quarter;
  }
  
  public function setRawEventConversionDimensions($rawEventConversionDimensions)
  {
    $this->rawEventConversionDimensions = $rawEventConversionDimensions;
  }
  
  public function getRawEventConversionDimensions()
  {
    return $this->rawEventConversionDimensions;
  }
  
  public function setWeek($week)
  {
    $this->week = $week;
  }
  
  public function getWeek()
  {
    return $this->week;
  }
  
  public function setYear($year)
  {
    $this->year = $year;
  }
  
  public function getYear()
  {
    return $this->year;
  }
}


class_alias(GoogleAdsSearchads360V0CommonSegments::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonSegments');
