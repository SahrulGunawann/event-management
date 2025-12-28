<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3HandlerEventHandler extends \Google\Model
{
  
  public $condition;
  
  public $event;
  protected $fulfillmentType = GoogleCloudDialogflowCxV3Fulfillment::class;
  protected $fulfillmentDataType = '';

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setFulfillment(GoogleCloudDialogflowCxV3Fulfillment $fulfillment)
  {
    $this->fulfillment = $fulfillment;
  }
  
  public function getFulfillment()
  {
    return $this->fulfillment;
  }
}


class_alias(GoogleCloudDialogflowCxV3HandlerEventHandler::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3HandlerEventHandler');
