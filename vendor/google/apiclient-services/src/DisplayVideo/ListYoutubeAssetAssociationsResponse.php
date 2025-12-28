<?php


namespace Google\Service\DisplayVideo;

class ListYoutubeAssetAssociationsResponse extends \Google\Collection
{
  protected $collection_key = 'youtubeAssetAssociations';
  
  public $nextPageToken;
  protected $youtubeAssetAssociationsType = YoutubeAssetAssociation::class;
  protected $youtubeAssetAssociationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setYoutubeAssetAssociations($youtubeAssetAssociations)
  {
    $this->youtubeAssetAssociations = $youtubeAssetAssociations;
  }
  
  public function getYoutubeAssetAssociations()
  {
    return $this->youtubeAssetAssociations;
  }
}


class_alias(ListYoutubeAssetAssociationsResponse::class, 'Google_Service_DisplayVideo_ListYoutubeAssetAssociationsResponse');
