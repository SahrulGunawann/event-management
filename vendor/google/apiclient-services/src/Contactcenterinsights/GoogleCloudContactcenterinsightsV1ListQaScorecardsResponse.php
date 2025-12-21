<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListQaScorecardsResponse extends \Google\Collection
{
  protected $collection_key = 'qaScorecards';
  
  public $nextPageToken;
  protected $qaScorecardsType = GoogleCloudContactcenterinsightsV1QaScorecard::class;
  protected $qaScorecardsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQaScorecards($qaScorecards)
  {
    $this->qaScorecards = $qaScorecards;
  }
  
  public function getQaScorecards()
  {
    return $this->qaScorecards;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ListQaScorecardsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListQaScorecardsResponse');
