<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1EventHandler extends \Google\Model
{
  
  public $event;
  
  public $name;
  
  public $targetFlow;
  
  public $targetPage;
  
  public $targetPlaybook;
  protected $triggerFulfillmentType = GoogleCloudDialogflowCxV3beta1Fulfillment::class;
  protected $triggerFulfillmentDataType = '';

  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTargetFlow($targetFlow)
  {
    $this->targetFlow = $targetFlow;
  }
  
  public function getTargetFlow()
  {
    return $this->targetFlow;
  }
  
  public function setTargetPage($targetPage)
  {
    $this->targetPage = $targetPage;
  }
  
  public function getTargetPage()
  {
    return $this->targetPage;
  }
  
  public function setTargetPlaybook($targetPlaybook)
  {
    $this->targetPlaybook = $targetPlaybook;
  }
  
  public function getTargetPlaybook()
  {
    return $this->targetPlaybook;
  }
  
  public function setTriggerFulfillment(GoogleCloudDialogflowCxV3beta1Fulfillment $triggerFulfillment)
  {
    $this->triggerFulfillment = $triggerFulfillment;
  }
  
  public function getTriggerFulfillment()
  {
    return $this->triggerFulfillment;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1EventHandler::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1EventHandler');
