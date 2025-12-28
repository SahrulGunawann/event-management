<?php


namespace Google\Service\DisplayVideo;

class AssetAssociation extends \Google\Model
{
  
  public const ROLE_ASSET_ROLE_UNSPECIFIED = 'ASSET_ROLE_UNSPECIFIED';
  
  public const ROLE_ASSET_ROLE_MAIN = 'ASSET_ROLE_MAIN';
  
  public const ROLE_ASSET_ROLE_BACKUP = 'ASSET_ROLE_BACKUP';
  
  public const ROLE_ASSET_ROLE_POLITE_LOAD = 'ASSET_ROLE_POLITE_LOAD';
  
  public const ROLE_ASSET_ROLE_HEADLINE = 'ASSET_ROLE_HEADLINE';
  
  public const ROLE_ASSET_ROLE_LONG_HEADLINE = 'ASSET_ROLE_LONG_HEADLINE';
  
  public const ROLE_ASSET_ROLE_BODY = 'ASSET_ROLE_BODY';
  
  public const ROLE_ASSET_ROLE_LONG_BODY = 'ASSET_ROLE_LONG_BODY';
  
  public const ROLE_ASSET_ROLE_CAPTION_URL = 'ASSET_ROLE_CAPTION_URL';
  
  public const ROLE_ASSET_ROLE_CALL_TO_ACTION = 'ASSET_ROLE_CALL_TO_ACTION';
  
  public const ROLE_ASSET_ROLE_ADVERTISER_NAME = 'ASSET_ROLE_ADVERTISER_NAME';
  
  public const ROLE_ASSET_ROLE_PRICE = 'ASSET_ROLE_PRICE';
  
  public const ROLE_ASSET_ROLE_ANDROID_APP_ID = 'ASSET_ROLE_ANDROID_APP_ID';
  
  public const ROLE_ASSET_ROLE_IOS_APP_ID = 'ASSET_ROLE_IOS_APP_ID';
  
  public const ROLE_ASSET_ROLE_RATING = 'ASSET_ROLE_RATING';
  
  public const ROLE_ASSET_ROLE_ICON = 'ASSET_ROLE_ICON';
  
  public const ROLE_ASSET_ROLE_COVER_IMAGE = 'ASSET_ROLE_COVER_IMAGE';
  
  public const ROLE_ASSET_ROLE_BACKGROUND_COLOR = 'ASSET_ROLE_BACKGROUND_COLOR';
  
  public const ROLE_ASSET_ROLE_ACCENT_COLOR = 'ASSET_ROLE_ACCENT_COLOR';
  
  public const ROLE_ASSET_ROLE_REQUIRE_LOGO = 'ASSET_ROLE_REQUIRE_LOGO';
  
  public const ROLE_ASSET_ROLE_REQUIRE_IMAGE = 'ASSET_ROLE_REQUIRE_IMAGE';
  
  public const ROLE_ASSET_ROLE_ENABLE_ASSET_ENHANCEMENTS = 'ASSET_ROLE_ENABLE_ASSET_ENHANCEMENTS';
  protected $assetType = Asset::class;
  protected $assetDataType = '';
  
  public $role;

  
  public function setAsset(Asset $asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(AssetAssociation::class, 'Google_Service_DisplayVideo_AssetAssociation');
