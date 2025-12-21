<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TransitionCoverageTransition extends \Google\Model
{
  
  public $covered;
  protected $eventHandlerType = GoogleCloudDialogflowCxV3EventHandler::class;
  protected $eventHandlerDataType = '';
  
  public $index;
  protected $sourceType = GoogleCloudDialogflowCxV3TransitionCoverageTransitionNode::class;
  protected $sourceDataType = '';
  protected $targetType = GoogleCloudDialogflowCxV3TransitionCoverageTransitionNode::class;
  protected $targetDataType = '';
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
  
  public function setEventHandler(GoogleCloudDialogflowCxV3EventHandler $eventHandler)
  {
    $this->eventHandler = $eventHandler;
  }
  
  public function getEventHandler()
  {
    return $this->eventHandler;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setSource(GoogleCloudDialogflowCxV3TransitionCoverageTransitionNode $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setTarget(GoogleCloudDialogflowCxV3TransitionCoverageTransitionNode $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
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


class_alias(GoogleCloudDialogflowCxV3TransitionCoverageTransition::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TransitionCoverageTransition');
