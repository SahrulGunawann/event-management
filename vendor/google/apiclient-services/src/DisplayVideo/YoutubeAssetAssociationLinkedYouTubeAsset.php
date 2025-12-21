<?php


namespace Google\Service\DisplayVideo;

class YoutubeAssetAssociationLinkedYouTubeAsset extends \Google\Model
{
  protected $affiliateLocationAssetFilterType = YoutubeAssetAssociationAffiliateLocationAssetFilter::class;
  protected $affiliateLocationAssetFilterDataType = '';
  protected $locationAssetFilterType = YoutubeAssetAssociationLocationAssetFilter::class;
  protected $locationAssetFilterDataType = '';
  protected $sitelinkAssetType = YoutubeAssetAssociationSitelinkAsset::class;
  protected $sitelinkAssetDataType = '';

  
  public function setAffiliateLocationAssetFilter(YoutubeAssetAssociationAffiliateLocationAssetFilter $affiliateLocationAssetFilter)
  {
    $this->affiliateLocationAssetFilter = $affiliateLocationAssetFilter;
  }
  
  public function getAffiliateLocationAssetFilter()
  {
    return $this->affiliateLocationAssetFilter;
  }
  
  public function setLocationAssetFilter(YoutubeAssetAssociationLocationAssetFilter $locationAssetFilter)
  {
    $this->locationAssetFilter = $locationAssetFilter;
  }
  
  public function getLocationAssetFilter()
  {
    return $this->locationAssetFilter;
  }
  
  public function setSitelinkAsset(YoutubeAssetAssociationSitelinkAsset $sitelinkAsset)
  {
    $this->sitelinkAsset = $sitelinkAsset;
  }
  
  public function getSitelinkAsset()
  {
    return $this->sitelinkAsset;
  }
}


class_alias(YoutubeAssetAssociationLinkedYouTubeAsset::class, 'Google_Service_DisplayVideo_YoutubeAssetAssociationLinkedYouTubeAsset');
