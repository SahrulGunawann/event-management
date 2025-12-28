<?php


namespace Google\Service\DisplayVideo;

class YoutubeAssetAssociation extends \Google\Model
{
  
  public const YOUTUBE_ASSET_TYPE_YOUTUBE_ASSET_TYPE_UNSPECIFIED = 'YOUTUBE_ASSET_TYPE_UNSPECIFIED';
  
  public const YOUTUBE_ASSET_TYPE_YOUTUBE_ASSET_TYPE_LOCATION = 'YOUTUBE_ASSET_TYPE_LOCATION';
  
  public const YOUTUBE_ASSET_TYPE_YOUTUBE_ASSET_TYPE_AFFILIATE_LOCATION = 'YOUTUBE_ASSET_TYPE_AFFILIATE_LOCATION';
  
  public const YOUTUBE_ASSET_TYPE_YOUTUBE_ASSET_TYPE_SITELINK = 'YOUTUBE_ASSET_TYPE_SITELINK';
  protected $linkedYoutubeAssetType = YoutubeAssetAssociationLinkedYouTubeAsset::class;
  protected $linkedYoutubeAssetDataType = '';
  
  public $name;
  
  public $youtubeAssetType;

  
  public function setLinkedYoutubeAsset(YoutubeAssetAssociationLinkedYouTubeAsset $linkedYoutubeAsset)
  {
    $this->linkedYoutubeAsset = $linkedYoutubeAsset;
  }
  
  public function getLinkedYoutubeAsset()
  {
    return $this->linkedYoutubeAsset;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setYoutubeAssetType($youtubeAssetType)
  {
    $this->youtubeAssetType = $youtubeAssetType;
  }
  
  public function getYoutubeAssetType()
  {
    return $this->youtubeAssetType;
  }
}


class_alias(YoutubeAssetAssociation::class, 'Google_Service_DisplayVideo_YoutubeAssetAssociation');
