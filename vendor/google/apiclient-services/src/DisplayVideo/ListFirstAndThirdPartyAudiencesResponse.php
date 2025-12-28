<?php


namespace Google\Service\DisplayVideo;

class ListFirstAndThirdPartyAudiencesResponse extends \Google\Collection
{
  protected $collection_key = 'firstAndThirdPartyAudiences';
  protected $firstAndThirdPartyAudiencesType = FirstAndThirdPartyAudience::class;
  protected $firstAndThirdPartyAudiencesDataType = 'array';
  
  public $nextPageToken;

  
  public function setFirstAndThirdPartyAudiences($firstAndThirdPartyAudiences)
  {
    $this->firstAndThirdPartyAudiences = $firstAndThirdPartyAudiences;
  }
  
  public function getFirstAndThirdPartyAudiences()
  {
    return $this->firstAndThirdPartyAudiences;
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


class_alias(ListFirstAndThirdPartyAudiencesResponse::class, 'Google_Service_DisplayVideo_ListFirstAndThirdPartyAudiencesResponse');
