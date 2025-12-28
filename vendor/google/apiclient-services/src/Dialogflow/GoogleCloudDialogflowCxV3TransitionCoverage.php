<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TransitionCoverage extends \Google\Collection
{
  protected $collection_key = 'transitions';
  
  public $coverageScore;
  protected $transitionsType = GoogleCloudDialogflowCxV3TransitionCoverageTransition::class;
  protected $transitionsDataType = 'array';

  
  public function setCoverageScore($coverageScore)
  {
    $this->coverageScore = $coverageScore;
  }
  
  public function getCoverageScore()
  {
    return $this->coverageScore;
  }
  
  public function setTransitions($transitions)
  {
    $this->transitions = $transitions;
  }
  
  public function getTransitions()
  {
    return $this->transitions;
  }
}


class_alias(GoogleCloudDialogflowCxV3TransitionCoverage::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TransitionCoverage');
