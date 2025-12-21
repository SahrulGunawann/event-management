<?php


namespace Google\Service\Dfareporting;

class TvCampaignSummariesListResponse extends \Google\Collection
{
  protected $collection_key = 'tvCampaignSummaries';
  
  public $kind;
  protected $tvCampaignSummariesType = TvCampaignSummary::class;
  protected $tvCampaignSummariesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTvCampaignSummaries($tvCampaignSummaries)
  {
    $this->tvCampaignSummaries = $tvCampaignSummaries;
  }
  
  public function getTvCampaignSummaries()
  {
    return $this->tvCampaignSummaries;
  }
}


class_alias(TvCampaignSummariesListResponse::class, 'Google_Service_Dfareporting_TvCampaignSummariesListResponse');
