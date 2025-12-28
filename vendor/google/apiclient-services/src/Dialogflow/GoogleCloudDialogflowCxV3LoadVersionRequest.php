<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3LoadVersionRequest extends \Google\Model
{
  
  public $allowOverrideAgentResources;

  
  public function setAllowOverrideAgentResources($allowOverrideAgentResources)
  {
    $this->allowOverrideAgentResources = $allowOverrideAgentResources;
  }
  
  public function getAllowOverrideAgentResources()
  {
    return $this->allowOverrideAgentResources;
  }
}


class_alias(GoogleCloudDialogflowCxV3LoadVersionRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3LoadVersionRequest');
