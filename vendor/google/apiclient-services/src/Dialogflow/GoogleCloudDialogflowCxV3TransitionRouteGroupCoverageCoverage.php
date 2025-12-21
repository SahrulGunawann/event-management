<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TransitionRouteGroupCoverageCoverage extends \Google\Collection
{
  protected $collection_key = 'transitions';
  
  public $coverageScore;
  protected $routeGroupType = GoogleCloudDialogflowCxV3TransitionRouteGroup::class;
  protected $routeGroupDataType = '';
  protected $transitionsType = GoogleCloudDialogflowCxV3TransitionRouteGroupCoverageCoverageTransition::class;
  protected $transitionsDataType = 'array';

  
  public function setCoverageScore($coverageScore)
  {
    $this->coverageScore = $coverageScore;
  }
  
  public function getCoverageScore()
  {
    return $this->coverageScore;
  }
  
  public function setRouteGroup(GoogleCloudDialogflowCxV3TransitionRouteGroup $routeGroup)
  {
    $this->routeGroup = $routeGroup;
  }
  
  public function getRouteGroup()
  {
    return $this->routeGroup;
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


class_alias(GoogleCloudDialogflowCxV3TransitionRouteGroupCoverageCoverage::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TransitionRouteGroupCoverageCoverage');
