<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListAssessmentRulesResponse extends \Google\Collection
{
  protected $collection_key = 'assessmentRules';
  protected $assessmentRulesType = GoogleCloudContactcenterinsightsV1AssessmentRule::class;
  protected $assessmentRulesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAssessmentRules($assessmentRules)
  {
    $this->assessmentRules = $assessmentRules;
  }
  
  public function getAssessmentRules()
  {
    return $this->assessmentRules;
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


class_alias(GoogleCloudContactcenterinsightsV1ListAssessmentRulesResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListAssessmentRulesResponse');
