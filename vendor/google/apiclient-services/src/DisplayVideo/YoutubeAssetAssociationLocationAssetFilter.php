<?php


namespace Google\Service\DisplayVideo;

class YoutubeAssetAssociationLocationAssetFilter extends \Google\Model
{
  
  public const LOCATION_MATCHING_TYPE_LOCATION_MATCHING_TYPE_UNSPECIFIED = 'LOCATION_MATCHING_TYPE_UNSPECIFIED';
  
  public const LOCATION_MATCHING_TYPE_SELECT_ALL = 'SELECT_ALL';
  
  public const LOCATION_MATCHING_TYPE_FILTER = 'FILTER';
  
  public const LOCATION_MATCHING_TYPE_SELECTED_ASSETS = 'SELECTED_ASSETS';
  
  public const LOCATION_MATCHING_TYPE_DISABLED = 'DISABLED';
  
  public $assetSetId;
  protected $locationMatchingFunctionType = YoutubeAssetAssociationLocationAssetFilterLocationMatchingFunction::class;
  protected $locationMatchingFunctionDataType = '';
  
  public $locationMatchingType;

  
  public function setAssetSetId($assetSetId)
  {
    $this->assetSetId = $assetSetId;
  }
  
  public function getAssetSetId()
  {
    return $this->assetSetId;
  }
  
  public function setLocationMatchingFunction(YoutubeAssetAssociationLocationAssetFilterLocationMatchingFunction $locationMatchingFunction)
  {
    $this->locationMatchingFunction = $locationMatchingFunction;
  }
  
  public function getLocationMatchingFunction()
  {
    return $this->locationMatchingFunction;
  }
  
  public function setLocationMatchingType($locationMatchingType)
  {
    $this->locationMatchingType = $locationMatchingType;
  }
  
  public function getLocationMatchingType()
  {
    return $this->locationMatchingType;
  }
}


class_alias(YoutubeAssetAssociationLocationAssetFilter::class, 'Google_Service_DisplayVideo_YoutubeAssetAssociationLocationAssetFilter');
