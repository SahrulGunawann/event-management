<?php


namespace Google\Service\DisplayVideo;

class YoutubeAssetAssociationAffiliateLocationAssetFilter extends \Google\Model
{
  
  public const AFFILIATE_LOCATION_MATCHING_TYPE_AFFILIATE_LOCATION_MATCHING_TYPE_UNSPECIFIED = 'AFFILIATE_LOCATION_MATCHING_TYPE_UNSPECIFIED';
  
  public const AFFILIATE_LOCATION_MATCHING_TYPE_SELECT_ALL = 'SELECT_ALL';
  
  public const AFFILIATE_LOCATION_MATCHING_TYPE_SELECTED_CHAINS = 'SELECTED_CHAINS';
  
  public const AFFILIATE_LOCATION_MATCHING_TYPE_DISABLED = 'DISABLED';
  protected $affiliateLocationMatchingFunctionType = YoutubeAssetAssociationAffiliateLocationAssetFilterAffiliateLocationMatchingFunction::class;
  protected $affiliateLocationMatchingFunctionDataType = '';
  
  public $affiliateLocationMatchingType;
  
  public $assetSetId;

  
  public function setAffiliateLocationMatchingFunction(YoutubeAssetAssociationAffiliateLocationAssetFilterAffiliateLocationMatchingFunction $affiliateLocationMatchingFunction)
  {
    $this->affiliateLocationMatchingFunction = $affiliateLocationMatchingFunction;
  }
  
  public function getAffiliateLocationMatchingFunction()
  {
    return $this->affiliateLocationMatchingFunction;
  }
  
  public function setAffiliateLocationMatchingType($affiliateLocationMatchingType)
  {
    $this->affiliateLocationMatchingType = $affiliateLocationMatchingType;
  }
  
  public function getAffiliateLocationMatchingType()
  {
    return $this->affiliateLocationMatchingType;
  }
  
  public function setAssetSetId($assetSetId)
  {
    $this->assetSetId = $assetSetId;
  }
  
  public function getAssetSetId()
  {
    return $this->assetSetId;
  }
}


class_alias(YoutubeAssetAssociationAffiliateLocationAssetFilter::class, 'Google_Service_DisplayVideo_YoutubeAssetAssociationAffiliateLocationAssetFilter');
