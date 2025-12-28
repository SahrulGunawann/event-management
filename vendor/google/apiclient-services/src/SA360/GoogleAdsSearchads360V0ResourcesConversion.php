<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesConversion extends \Google\Model
{
  
  public const ASSET_FIELD_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ASSET_FIELD_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const ASSET_FIELD_TYPE_HEADLINE = 'HEADLINE';
  
  public const ASSET_FIELD_TYPE_DESCRIPTION = 'DESCRIPTION';
  
  public const ASSET_FIELD_TYPE_MANDATORY_AD_TEXT = 'MANDATORY_AD_TEXT';
  
  public const ASSET_FIELD_TYPE_MARKETING_IMAGE = 'MARKETING_IMAGE';
  
  public const ASSET_FIELD_TYPE_MEDIA_BUNDLE = 'MEDIA_BUNDLE';
  
  public const ASSET_FIELD_TYPE_YOUTUBE_VIDEO = 'YOUTUBE_VIDEO';
  
  public const ASSET_FIELD_TYPE_BOOK_ON_GOOGLE = 'BOOK_ON_GOOGLE';
  
  public const ASSET_FIELD_TYPE_LEAD_FORM = 'LEAD_FORM';
  
  public const ASSET_FIELD_TYPE_PROMOTION = 'PROMOTION';
  
  public const ASSET_FIELD_TYPE_CALLOUT = 'CALLOUT';
  
  public const ASSET_FIELD_TYPE_STRUCTURED_SNIPPET = 'STRUCTURED_SNIPPET';
  
  public const ASSET_FIELD_TYPE_SITELINK = 'SITELINK';
  
  public const ASSET_FIELD_TYPE_MOBILE_APP = 'MOBILE_APP';
  
  public const ASSET_FIELD_TYPE_HOTEL_CALLOUT = 'HOTEL_CALLOUT';
  
  public const ASSET_FIELD_TYPE_CALL = 'CALL';
  
  public const ASSET_FIELD_TYPE_PRICE = 'PRICE';
  
  public const ASSET_FIELD_TYPE_LONG_HEADLINE = 'LONG_HEADLINE';
  
  public const ASSET_FIELD_TYPE_BUSINESS_NAME = 'BUSINESS_NAME';
  
  public const ASSET_FIELD_TYPE_SQUARE_MARKETING_IMAGE = 'SQUARE_MARKETING_IMAGE';
  
  public const ASSET_FIELD_TYPE_PORTRAIT_MARKETING_IMAGE = 'PORTRAIT_MARKETING_IMAGE';
  
  public const ASSET_FIELD_TYPE_LOGO = 'LOGO';
  
  public const ASSET_FIELD_TYPE_LANDSCAPE_LOGO = 'LANDSCAPE_LOGO';
  
  public const ASSET_FIELD_TYPE_VIDEO = 'VIDEO';
  
  public const ASSET_FIELD_TYPE_CALL_TO_ACTION_SELECTION = 'CALL_TO_ACTION_SELECTION';
  
  public const ASSET_FIELD_TYPE_AD_IMAGE = 'AD_IMAGE';
  
  public const ASSET_FIELD_TYPE_BUSINESS_LOGO = 'BUSINESS_LOGO';
  
  public const ASSET_FIELD_TYPE_HOTEL_PROPERTY = 'HOTEL_PROPERTY';
  
  public const ASSET_FIELD_TYPE_DISCOVERY_CAROUSEL_CARD = 'DISCOVERY_CAROUSEL_CARD';
  
  public const ASSET_FIELD_TYPE_LONG_DESCRIPTION = 'LONG_DESCRIPTION';
  
  public const ASSET_FIELD_TYPE_CALL_TO_ACTION = 'CALL_TO_ACTION';
  
  public const ATTRIBUTION_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ATTRIBUTION_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const ATTRIBUTION_TYPE_VISIT = 'VISIT';
  
  public const ATTRIBUTION_TYPE_CRITERION_AD = 'CRITERION_AD';
  
  public const PRODUCT_CHANNEL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const PRODUCT_CHANNEL_UNKNOWN = 'UNKNOWN';
  
  public const PRODUCT_CHANNEL_ONLINE = 'ONLINE';
  
  public const PRODUCT_CHANNEL_LOCAL = 'LOCAL';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_REMOVED = 'REMOVED';
  
  public $adId;
  
  public $advertiserConversionId;
  
  public $assetFieldType;
  
  public $assetId;
  
  public $attributionType;
  
  public $clickId;
  
  public $conversionDateTime;
  
  public $conversionLastModifiedDateTime;
  
  public $conversionQuantity;
  
  public $conversionRevenueMicros;
  
  public $conversionVisitDateTime;
  
  public $criterionId;
  
  public $floodlightOrderId;
  
  public $floodlightOriginalRevenue;
  
  public $id;
  
  public $merchantId;
  
  public $productChannel;
  
  public $productCountryCode;
  
  public $productId;
  
  public $productLanguageCode;
  
  public $productStoreId;
  
  public $resourceName;
  
  public $status;
  
  public $visitId;

  
  public function setAdId($adId)
  {
    $this->adId = $adId;
  }
  
  public function getAdId()
  {
    return $this->adId;
  }
  
  public function setAdvertiserConversionId($advertiserConversionId)
  {
    $this->advertiserConversionId = $advertiserConversionId;
  }
  
  public function getAdvertiserConversionId()
  {
    return $this->advertiserConversionId;
  }
  
  public function setAssetFieldType($assetFieldType)
  {
    $this->assetFieldType = $assetFieldType;
  }
  
  public function getAssetFieldType()
  {
    return $this->assetFieldType;
  }
  
  public function setAssetId($assetId)
  {
    $this->assetId = $assetId;
  }
  
  public function getAssetId()
  {
    return $this->assetId;
  }
  
  public function setAttributionType($attributionType)
  {
    $this->attributionType = $attributionType;
  }
  
  public function getAttributionType()
  {
    return $this->attributionType;
  }
  
  public function setClickId($clickId)
  {
    $this->clickId = $clickId;
  }
  
  public function getClickId()
  {
    return $this->clickId;
  }
  
  public function setConversionDateTime($conversionDateTime)
  {
    $this->conversionDateTime = $conversionDateTime;
  }
  
  public function getConversionDateTime()
  {
    return $this->conversionDateTime;
  }
  
  public function setConversionLastModifiedDateTime($conversionLastModifiedDateTime)
  {
    $this->conversionLastModifiedDateTime = $conversionLastModifiedDateTime;
  }
  
  public function getConversionLastModifiedDateTime()
  {
    return $this->conversionLastModifiedDateTime;
  }
  
  public function setConversionQuantity($conversionQuantity)
  {
    $this->conversionQuantity = $conversionQuantity;
  }
  
  public function getConversionQuantity()
  {
    return $this->conversionQuantity;
  }
  
  public function setConversionRevenueMicros($conversionRevenueMicros)
  {
    $this->conversionRevenueMicros = $conversionRevenueMicros;
  }
  
  public function getConversionRevenueMicros()
  {
    return $this->conversionRevenueMicros;
  }
  
  public function setConversionVisitDateTime($conversionVisitDateTime)
  {
    $this->conversionVisitDateTime = $conversionVisitDateTime;
  }
  
  public function getConversionVisitDateTime()
  {
    return $this->conversionVisitDateTime;
  }
  
  public function setCriterionId($criterionId)
  {
    $this->criterionId = $criterionId;
  }
  
  public function getCriterionId()
  {
    return $this->criterionId;
  }
  
  public function setFloodlightOrderId($floodlightOrderId)
  {
    $this->floodlightOrderId = $floodlightOrderId;
  }
  
  public function getFloodlightOrderId()
  {
    return $this->floodlightOrderId;
  }
  
  public function setFloodlightOriginalRevenue($floodlightOriginalRevenue)
  {
    $this->floodlightOriginalRevenue = $floodlightOriginalRevenue;
  }
  
  public function getFloodlightOriginalRevenue()
  {
    return $this->floodlightOriginalRevenue;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setProductChannel($productChannel)
  {
    $this->productChannel = $productChannel;
  }
  
  public function getProductChannel()
  {
    return $this->productChannel;
  }
  
  public function setProductCountryCode($productCountryCode)
  {
    $this->productCountryCode = $productCountryCode;
  }
  
  public function getProductCountryCode()
  {
    return $this->productCountryCode;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setProductLanguageCode($productLanguageCode)
  {
    $this->productLanguageCode = $productLanguageCode;
  }
  
  public function getProductLanguageCode()
  {
    return $this->productLanguageCode;
  }
  
  public function setProductStoreId($productStoreId)
  {
    $this->productStoreId = $productStoreId;
  }
  
  public function getProductStoreId()
  {
    return $this->productStoreId;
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
  
  public function setVisitId($visitId)
  {
    $this->visitId = $visitId;
  }
  
  public function getVisitId()
  {
    return $this->visitId;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesConversion::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesConversion');
