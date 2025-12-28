<?php


namespace Google\Service\DisplayVideo;

class ListCombinedAudiencesResponse extends \Google\Collection
{
  protected $collection_key = 'combinedAudiences';
  protected $combinedAudiencesType = CombinedAudience::class;
  protected $combinedAudiencesDataType = 'array';
  
  public $nextPageToken;

  
  public function setCombinedAudiences($combinedAudiences)
  {
    $this->combinedAudiences = $combinedAudiences;
  }
  
  public function getCombinedAudiences()
  {
    return $this->combinedAudiences;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListCombinedAudiencesResponse::class, 'Google_Service_DisplayVideo_ListCombinedAudiencesResponse');
