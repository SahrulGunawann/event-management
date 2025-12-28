<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListQaScorecardRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'qaScorecardRevisions';
  
  public $nextPageToken;
  protected $qaScorecardRevisionsType = GoogleCloudContactcenterinsightsV1QaScorecardRevision::class;
  protected $qaScorecardRevisionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQaScorecardRevisions($qaScorecardRevisions)
  {
    $this->qaScorecardRevisions = $qaScorecardRevisions;
  }
  
  public function getQaScorecardRevisions()
  {
    return $this->qaScorecardRevisions;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ListQaScorecardRevisionsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListQaScorecardRevisionsResponse');
