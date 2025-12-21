<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TransitionRouteGroupCoverage extends \Google\Collection
{
  protected $collection_key = 'coverages';
  
  public $coverageScore;
  protected $coveragesType = GoogleCloudDialogflowCxV3TransitionRouteGroupCoverageCoverage::class;
  protected $coveragesDataType = 'array';

  
  public function setCoverageScore($coverageScore)
  {
    $this->coverageScore = $coverageScore;
  }
  
  public function getCoverageScore()
  {
    return $this->coverageScore;
  }
  
  public function setCoverages($coverages)
  {
    $this->coverages = $coverages;
  }
  
  public function getCoverages()
  {
    return $this->coverages;
  }
}


class_alias(GoogleCloudDialogflowCxV3TransitionRouteGroupCoverage::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TransitionRouteGroupCoverage');
