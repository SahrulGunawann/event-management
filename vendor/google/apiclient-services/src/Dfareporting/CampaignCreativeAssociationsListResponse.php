<?php


namespace Google\Service\Dfareporting;

class CampaignCreativeAssociationsListResponse extends \Google\Collection
{
  protected $collection_key = 'campaignCreativeAssociations';
  protected $campaignCreativeAssociationsType = CampaignCreativeAssociation::class;
  protected $campaignCreativeAssociationsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setCampaignCreativeAssociations($campaignCreativeAssociations)
  {
    $this->campaignCreativeAssociations = $campaignCreativeAssociations;
  }
  
  public function getCampaignCreativeAssociations()
  {
    return $this->campaignCreativeAssociations;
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


class_alias(CampaignCreativeAssociationsListResponse::class, 'Google_Service_Dfareporting_CampaignCreativeAssociationsListResponse');
