<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1DeployFlowResponse extends \Google\Model
{
  
  public $deployment;
  protected $environmentType = GoogleCloudDialogflowCxV3beta1Environment::class;
  protected $environmentDataType = '';

  
  public function setDeployment($deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setEnvironment(GoogleCloudDialogflowCxV3beta1Environment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1DeployFlowResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1DeployFlowResponse');
