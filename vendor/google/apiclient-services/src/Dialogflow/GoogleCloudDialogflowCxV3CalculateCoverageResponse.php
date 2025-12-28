<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3CalculateCoverageResponse extends \Google\Model
{
  
  public $agent;
  protected $intentCoverageType = GoogleCloudDialogflowCxV3IntentCoverage::class;
  protected $intentCoverageDataType = '';
  protected $routeGroupCoverageType = GoogleCloudDialogflowCxV3TransitionRouteGroupCoverage::class;
  protected $routeGroupCoverageDataType = '';
  protected $transitionCoverageType = GoogleCloudDialogflowCxV3TransitionCoverage::class;
  protected $transitionCoverageDataType = '';

  
  public function setAgent($agent)
  {
    $this->agent = $agent;
  }
  
  public function getAgent()
  {
    return $this->agent;
  }
  
  public function setIntentCoverage(GoogleCloudDialogflowCxV3IntentCoverage $intentCoverage)
  {
    $this->intentCoverage = $intentCoverage;
  }
  
  public function getIntentCoverage()
  {
    return $this->intentCoverage;
  }
  
  public function setRouteGroupCoverage(GoogleCloudDialogflowCxV3TransitionRouteGroupCoverage $routeGroupCoverage)
  {
    $this->routeGroupCoverage = $routeGroupCoverage;
  }
  
  public function getRouteGroupCoverage()
  {
    return $this->routeGroupCoverage;
  }
  
  public function setTransitionCoverage(GoogleCloudDialogflowCxV3TransitionCoverage $transitionCoverage)
  {
    $this->transitionCoverage = $transitionCoverage;
  }
  
  public function getTransitionCoverage()
  {
    return $this->transitionCoverage;
  }
}


class_alias(GoogleCloudDialogflowCxV3CalculateCoverageResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3CalculateCoverageResponse');
