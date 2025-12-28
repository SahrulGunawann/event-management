<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1WebhookRequestIntentInfoIntentParameterValue extends \Google\Model
{
  
  public $originalValue;
  
  public $resolvedValue;

  
  public function setOriginalValue($originalValue)
  {
    $this->originalValue = $originalValue;
  }
  
  public function getOriginalValue()
  {
    return $this->originalValue;
  }
  
  public function setResolvedValue($resolvedValue)
  {
    $this->resolvedValue = $resolvedValue;
  }
  
  public function getResolvedValue()
  {
    return $this->resolvedValue;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1WebhookRequestIntentInfoIntentParameterValue::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1WebhookRequestIntentInfoIntentParameterValue');
