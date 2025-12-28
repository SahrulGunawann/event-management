<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DeployFlowRequest extends \Google\Model
{
  
  public $flowVersion;

  
  public function setFlowVersion($flowVersion)
  {
    $this->flowVersion = $flowVersion;
  }
  
  public function getFlowVersion()
  {
    return $this->flowVersion;
  }
}


class_alias(GoogleCloudDialogflowCxV3DeployFlowRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DeployFlowRequest');
