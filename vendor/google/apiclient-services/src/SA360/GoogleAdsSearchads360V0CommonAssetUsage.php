<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonAssetUsage extends \Google\Model
{
  
  public const SERVED_ASSET_FIELD_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const SERVED_ASSET_FIELD_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const SERVED_ASSET_FIELD_TYPE_HEADLINE_1 = 'HEADLINE_1';
  
  public const SERVED_ASSET_FIELD_TYPE_HEADLINE_2 = 'HEADLINE_2';
  
  public const SERVED_ASSET_FIELD_TYPE_HEADLINE_3 = 'HEADLINE_3';
  
  public const SERVED_ASSET_FIELD_TYPE_DESCRIPTION_1 = 'DESCRIPTION_1';
  
  public const SERVED_ASSET_FIELD_TYPE_DESCRIPTION_2 = 'DESCRIPTION_2';
  
  public const SERVED_ASSET_FIELD_TYPE_HEADLINE = 'HEADLINE';
  
  public const SERVED_ASSET_FIELD_TYPE_HEADLINE_IN_PORTRAIT = 'HEADLINE_IN_PORTRAIT';
  
  public const SERVED_ASSET_FIELD_TYPE_LONG_HEADLINE = 'LONG_HEADLINE';
  
  public const SERVED_ASSET_FIELD_TYPE_DESCRIPTION = 'DESCRIPTION';
  
  public const SERVED_ASSET_FIELD_TYPE_DESCRIPTION_IN_PORTRAIT = 'DESCRIPTION_IN_PORTRAIT';
  
  public const SERVED_ASSET_FIELD_TYPE_BUSINESS_NAME_IN_PORTRAIT = 'BUSINESS_NAME_IN_PORTRAIT';
  
  public const SERVED_ASSET_FIELD_TYPE_BUSINESS_NAME = 'BUSINESS_NAME';
  
  public const SERVED_ASSET_FIELD_TYPE_MARKETING_IMAGE = 'MARKETING_IMAGE';
  
  public const SERVED_ASSET_FIELD_TYPE_MARKETING_IMAGE_IN_PORTRAIT = 'MARKETING_IMAGE_IN_PORTRAIT';
  
  public const SERVED_ASSET_FIELD_TYPE_SQUARE_MARKETING_IMAGE = 'SQUARE_MARKETING_IMAGE';
  
  public const SERVED_ASSET_FIELD_TYPE_PORTRAIT_MARKETING_IMAGE = 'PORTRAIT_MARKETING_IMAGE';
  
  public const SERVED_ASSET_FIELD_TYPE_LOGO = 'LOGO';
  
  public const SERVED_ASSET_FIELD_TYPE_LANDSCAPE_LOGO = 'LANDSCAPE_LOGO';
  
  public const SERVED_ASSET_FIELD_TYPE_CALL_TO_ACTION = 'CALL_TO_ACTION';
  
  public const SERVED_ASSET_FIELD_TYPE_YOU_TUBE_VIDEO = 'YOU_TUBE_VIDEO';
  
  public const SERVED_ASSET_FIELD_TYPE_SITELINK = 'SITELINK';
  
  public const SERVED_ASSET_FIELD_TYPE_CALL = 'CALL';
  
  public const SERVED_ASSET_FIELD_TYPE_MOBILE_APP = 'MOBILE_APP';
  
  public const SERVED_ASSET_FIELD_TYPE_CALLOUT = 'CALLOUT';
  
  public const SERVED_ASSET_FIELD_TYPE_STRUCTURED_SNIPPET = 'STRUCTURED_SNIPPET';
  
  public const SERVED_ASSET_FIELD_TYPE_PRICE = 'PRICE';
  
  public const SERVED_ASSET_FIELD_TYPE_PROMOTION = 'PROMOTION';
  
  public const SERVED_ASSET_FIELD_TYPE_AD_IMAGE = 'AD_IMAGE';
  
  public const SERVED_ASSET_FIELD_TYPE_LEAD_FORM = 'LEAD_FORM';
  
  public const SERVED_ASSET_FIELD_TYPE_BUSINESS_LOGO = 'BUSINESS_LOGO';
  
  public const SERVED_ASSET_FIELD_TYPE_DESCRIPTION_PREFIX = 'DESCRIPTION_PREFIX';
  
  public $asset;
  
  public $servedAssetFieldType;

  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setServedAssetFieldType($servedAssetFieldType)
  {
    $this->servedAssetFieldType = $servedAssetFieldType;
  }
  
  public function getServedAssetFieldType()
  {
    return $this->servedAssetFieldType;
  }
}


class_alias(GoogleAdsSearchads360V0CommonAssetUsage::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonAssetUsage');
