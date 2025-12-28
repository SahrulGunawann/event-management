<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1FulfillmentSetParameterAction extends \Google\Model
{
  
  public $parameter;
  
  public $value;

  
  public function setParameter($parameter)
  {
    $this->parameter = $parameter;
  }
  
  public function getParameter()
  {
    return $this->parameter;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1FulfillmentSetParameterAction::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1FulfillmentSetParameterAction');
