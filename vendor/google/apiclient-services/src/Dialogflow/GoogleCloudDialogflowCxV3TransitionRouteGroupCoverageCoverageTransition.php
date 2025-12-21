<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TransitionRouteGroupCoverageCoverageTransition extends \Google\Model
{
  
  public $covered;
  protected $transitionRouteType = GoogleCloudDialogflowCxV3TransitionRoute::class;
  protected $transitionRouteDataType = '';

  
  public function setCovered($covered)
  {
    $this->covered = $covered;
  }
  
  public function getCovered()
  {
    return $this->covered;
  }
  
  public function setTransitionRoute(GoogleCloudDialogflowCxV3TransitionRoute $transitionRoute)
  {
    $this->transitionRoute = $transitionRoute;
  }
  
  public function getTransitionRoute()
  {
    return $this->transitionRoute;
  }
}


class_alias(GoogleCloudDialogflowCxV3TransitionRouteGroupCoverageCoverageTransition::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TransitionRouteGroupCoverageCoverageTransition');
