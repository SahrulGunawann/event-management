<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3Handler extends \Google\Model
{
  protected $eventHandlerType = GoogleCloudDialogflowCxV3HandlerEventHandler::class;
  protected $eventHandlerDataType = '';
  protected $lifecycleHandlerType = GoogleCloudDialogflowCxV3HandlerLifecycleHandler::class;
  protected $lifecycleHandlerDataType = '';

  
  public function setEventHandler(GoogleCloudDialogflowCxV3HandlerEventHandler $eventHandler)
  {
    $this->eventHandler = $eventHandler;
  }
  
  public function getEventHandler()
  {
    return $this->eventHandler;
  }
  
  public function setLifecycleHandler(GoogleCloudDialogflowCxV3HandlerLifecycleHandler $lifecycleHandler)
  {
    $this->lifecycleHandler = $lifecycleHandler;
  }
  
  public function getLifecycleHandler()
  {
    return $this->lifecycleHandler;
  }
}


class_alias(GoogleCloudDialogflowCxV3Handler::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3Handler');
