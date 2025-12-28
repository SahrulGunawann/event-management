<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3HandlerLifecycleHandler extends \Google\Model
{
  
  public $condition;
  protected $fulfillmentType = GoogleCloudDialogflowCxV3Fulfillment::class;
  protected $fulfillmentDataType = '';
  
  public $lifecycleStage;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setFulfillment(GoogleCloudDialogflowCxV3Fulfillment $fulfillment)
  {
    $this->fulfillment = $fulfillment;
  }
  
  public function getFulfillment()
  {
    return $this->fulfillment;
  }
  
  public function setLifecycleStage($lifecycleStage)
  {
    $this->lifecycleStage = $lifecycleStage;
  }
  
  public function getLifecycleStage()
  {
    return $this->lifecycleStage;
  }
}


class_alias(GoogleCloudDialogflowCxV3HandlerLifecycleHandler::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3HandlerLifecycleHandler');
