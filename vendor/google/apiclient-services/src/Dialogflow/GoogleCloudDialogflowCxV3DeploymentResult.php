<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DeploymentResult extends \Google\Collection
{
  protected $collection_key = 'deploymentTestResults';
  
  public $deploymentTestResults;
  
  public $experiment;

  
  public function setDeploymentTestResults($deploymentTestResults)
  {
    $this->deploymentTestResults = $deploymentTestResults;
  }
  
  public function getDeploymentTestResults()
  {
    return $this->deploymentTestResults;
  }
  
  public function setExperiment($experiment)
  {
    $this->experiment = $experiment;
  }
  
  public function getExperiment()
  {
    return $this->experiment;
  }
}


class_alias(GoogleCloudDialogflowCxV3DeploymentResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DeploymentResult');
