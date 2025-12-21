<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3IntentCoverage extends \Google\Collection
{
  protected $collection_key = 'intents';
  
  public $coverageScore;
  protected $intentsType = GoogleCloudDialogflowCxV3IntentCoverageIntent::class;
  protected $intentsDataType = 'array';

  
  public function setCoverageScore($coverageScore)
  {
    $this->coverageScore = $coverageScore;
  }
  
  public function getCoverageScore()
  {
    return $this->coverageScore;
  }
  
  public function setIntents($intents)
  {
    $this->intents = $intents;
  }
  
  public function getIntents()
  {
    return $this->intents;
  }
}


class_alias(GoogleCloudDialogflowCxV3IntentCoverage::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3IntentCoverage');
