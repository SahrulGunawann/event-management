<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAssetGroupAsset extends \Google\Model
{
  
  public const FIELD_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const FIELD_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const FIELD_TYPE_HEADLINE = 'HEADLINE';
  
  public const FIELD_TYPE_DESCRIPTION = 'DESCRIPTION';
  
  public const FIELD_TYPE_MANDATORY_AD_TEXT = 'MANDATORY_AD_TEXT';
  
  public const FIELD_TYPE_MARKETING_IMAGE = 'MARKETING_IMAGE';
  
  public const FIELD_TYPE_MEDIA_BUNDLE = 'MEDIA_BUNDLE';
  
  public const FIELD_TYPE_YOUTUBE_VIDEO = 'YOUTUBE_VIDEO';
  
  public const FIELD_TYPE_BOOK_ON_GOOGLE = 'BOOK_ON_GOOGLE';
  
  public const FIELD_TYPE_LEAD_FORM = 'LEAD_FORM';
  
  public const FIELD_TYPE_PROMOTION = 'PROMOTION';
  
  public const FIELD_TYPE_CALLOUT = 'CALLOUT';
  
  public const FIELD_TYPE_STRUCTURED_SNIPPET = 'STRUCTURED_SNIPPET';
  
  public const FIELD_TYPE_SITELINK = 'SITELINK';
  
  public const FIELD_TYPE_MOBILE_APP = 'MOBILE_APP';
  
  public const FIELD_TYPE_HOTEL_CALLOUT = 'HOTEL_CALLOUT';
  
  public const FIELD_TYPE_CALL = 'CALL';
  
  public const FIELD_TYPE_PRICE = 'PRICE';
  
  public const FIELD_TYPE_LONG_HEADLINE = 'LONG_HEADLINE';
  
  public const FIELD_TYPE_BUSINESS_NAME = 'BUSINESS_NAME';
  
  public const FIELD_TYPE_SQUARE_MARKETING_IMAGE = 'SQUARE_MARKETING_IMAGE';
  
  public const FIELD_TYPE_PORTRAIT_MARKETING_IMAGE = 'PORTRAIT_MARKETING_IMAGE';
  
  public const FIELD_TYPE_LOGO = 'LOGO';
  
  public const FIELD_TYPE_LANDSCAPE_LOGO = 'LANDSCAPE_LOGO';
  
  public const FIELD_TYPE_VIDEO = 'VIDEO';
  
  public const FIELD_TYPE_CALL_TO_ACTION_SELECTION = 'CALL_TO_ACTION_SELECTION';
  
  public const FIELD_TYPE_AD_IMAGE = 'AD_IMAGE';
  
  public const FIELD_TYPE_BUSINESS_LOGO = 'BUSINESS_LOGO';
  
  public const FIELD_TYPE_HOTEL_PROPERTY = 'HOTEL_PROPERTY';
  
  public const FIELD_TYPE_DISCOVERY_CAROUSEL_CARD = 'DISCOVERY_CAROUSEL_CARD';
  
  public const FIELD_TYPE_LONG_DESCRIPTION = 'LONG_DESCRIPTION';
  
  public const FIELD_TYPE_CALL_TO_ACTION = 'CALL_TO_ACTION';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_REMOVED = 'REMOVED';
  
  public const STATUS_PAUSED = 'PAUSED';
  
  public $asset;
  
  public $assetGroup;
  
  public $fieldType;
  
  public $resourceName;
  
  public $status;

  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setAssetGroup($assetGroup)
  {
    $this->assetGroup = $assetGroup;
  }
  
  public function getAssetGroup()
  {
    return $this->assetGroup;
  }
  
  public function setFieldType($fieldType)
  {
    $this->fieldType = $fieldType;
  }
  
  public function getFieldType()
  {
    return $this->fieldType;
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
}


class_alias(GoogleAdsSearchads360V0ResourcesAssetGroupAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAssetGroupAsset');
