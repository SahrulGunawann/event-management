<?php


namespace Google\Service\DisplayVideo;

class ListCampaignsResponse extends \Google\Collection
{
  protected $collection_key = 'campaigns';
  protected $campaignsType = Campaign::class;
  protected $campaignsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCampaigns($campaigns)
  {
    $this->campaigns = $campaigns;
  }
  
  public function getCampaigns()
  {
    return $this->campaigns;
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


class_alias(ListCampaignsResponse::class, 'Google_Service_DisplayVideo_ListCampaignsResponse');
