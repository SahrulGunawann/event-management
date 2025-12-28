<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListAnalysesResponse extends \Google\Collection
{
  protected $collection_key = 'analyses';
  protected $analysesType = GoogleCloudContactcenterinsightsV1Analysis::class;
  protected $analysesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAnalyses($analyses)
  {
    $this->analyses = $analyses;
  }
  
  public function getAnalyses()
  {
    return $this->analyses;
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


class_alias(GoogleCloudContactcenterinsightsV1ListAnalysesResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListAnalysesResponse');
