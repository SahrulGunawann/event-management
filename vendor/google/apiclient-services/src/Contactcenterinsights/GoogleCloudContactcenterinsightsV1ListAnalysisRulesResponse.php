<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListAnalysisRulesResponse extends \Google\Collection
{
  protected $collection_key = 'analysisRules';
  protected $analysisRulesType = GoogleCloudContactcenterinsightsV1AnalysisRule::class;
  protected $analysisRulesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAnalysisRules($analysisRules)
  {
    $this->analysisRules = $analysisRules;
  }
  
  public function getAnalysisRules()
  {
    return $this->analysisRules;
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


class_alias(GoogleCloudContactcenterinsightsV1ListAnalysisRulesResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListAnalysisRulesResponse');
