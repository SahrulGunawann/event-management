<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3WebhookRequestIntentInfo extends \Google\Model
{
  
  public $confidence;
  
  public $displayName;
  
  public $lastMatchedIntent;
  protected $parametersType = GoogleCloudDialogflowCxV3WebhookRequestIntentInfoIntentParameterValue::class;
  protected $parametersDataType = 'map';

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLastMatchedIntent($lastMatchedIntent)
  {
    $this->lastMatchedIntent = $lastMatchedIntent;
  }
  
  public function getLastMatchedIntent()
  {
    return $this->lastMatchedIntent;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudDialogflowCxV3WebhookRequestIntentInfo::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3WebhookRequestIntentInfo');
