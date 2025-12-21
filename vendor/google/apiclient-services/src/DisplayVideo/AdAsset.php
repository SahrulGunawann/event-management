<?php


namespace Google\Service\DisplayVideo;

class AdAsset extends \Google\Model
{
  
  public const AD_ASSET_TYPE_AD_ASSET_TYPE_UNSPECIFIED = 'AD_ASSET_TYPE_UNSPECIFIED';
  
  public const AD_ASSET_TYPE_AD_ASSET_TYPE_IMAGE = 'AD_ASSET_TYPE_IMAGE';
  
  public const AD_ASSET_TYPE_AD_ASSET_TYPE_YOUTUBE_VIDEO = 'AD_ASSET_TYPE_YOUTUBE_VIDEO';
  
  public const ENTITY_STATUS_ENTITY_STATUS_UNSPECIFIED = 'ENTITY_STATUS_UNSPECIFIED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ACTIVE = 'ENTITY_STATUS_ACTIVE';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ARCHIVED = 'ENTITY_STATUS_ARCHIVED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_DRAFT = 'ENTITY_STATUS_DRAFT';
  
  public const ENTITY_STATUS_ENTITY_STATUS_PAUSED = 'ENTITY_STATUS_PAUSED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_SCHEDULED_FOR_DELETION = 'ENTITY_STATUS_SCHEDULED_FOR_DELETION';
  
  public $adAssetId;
  
  public $adAssetType;
  
  public $entityStatus;
  
  public $name;
  protected $youtubeVideoAssetType = YoutubeVideoAsset::class;
  protected $youtubeVideoAssetDataType = '';

  
  public function setAdAssetId($adAssetId)
  {
    $this->adAssetId = $adAssetId;
  }
  
  public function getAdAssetId()
  {
    return $this->adAssetId;
  }
  
  public function setAdAssetType($adAssetType)
  {
    $this->adAssetType = $adAssetType;
  }
  
  public function getAdAssetType()
  {
    return $this->adAssetType;
  }
  
  public function setEntityStatus($entityStatus)
  {
    $this->entityStatus = $entityStatus;
  }
  
  public function getEntityStatus()
  {
    return $this->entityStatus;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setYoutubeVideoAsset(YoutubeVideoAsset $youtubeVideoAsset)
  {
    $this->youtubeVideoAsset = $youtubeVideoAsset;
  }
  
  public function getYoutubeVideoAsset()
  {
    return $this->youtubeVideoAsset;
  }
}


class_alias(AdAsset::class, 'Google_Service_DisplayVideo_AdAsset');
