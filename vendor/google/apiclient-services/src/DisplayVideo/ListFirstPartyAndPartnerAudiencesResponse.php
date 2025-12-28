<?php


namespace Google\Service\DisplayVideo;

class ListFirstPartyAndPartnerAudiencesResponse extends \Google\Collection
{
  protected $collection_key = 'firstPartyAndPartnerAudiences';
  protected $firstPartyAndPartnerAudiencesType = FirstPartyAndPartnerAudience::class;
  protected $firstPartyAndPartnerAudiencesDataType = 'array';
  
  public $nextPageToken;

  
  public function setFirstPartyAndPartnerAudiences($firstPartyAndPartnerAudiences)
  {
    $this->firstPartyAndPartnerAudiences = $firstPartyAndPartnerAudiences;
  }
  
  public function getFirstPartyAndPartnerAudiences()
  {
    return $this->firstPartyAndPartnerAudiences;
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


class_alias(ListFirstPartyAndPartnerAudiencesResponse::class, 'Google_Service_DisplayVideo_ListFirstPartyAndPartnerAudiencesResponse');
