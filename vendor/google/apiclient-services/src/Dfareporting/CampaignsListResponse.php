<?php


namespace Google\Service\Dfareporting;

class CampaignsListResponse extends \Google\Collection
{
  protected $collection_key = 'campaigns';
  protected $campaignsType = Campaign::class;
  protected $campaignsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setCampaigns($campaigns)
  {
    $this->campaigns = $campaigns;
  }
  
  public function getCampaigns()
  {
    return $this->campaigns;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(CampaignsListResponse::class, 'Google_Service_Dfareporting_CampaignsListResponse');
