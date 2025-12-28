<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1EnvironmentTestCasesConfig extends \Google\Collection
{
  protected $collection_key = 'testCases';
  
  public $enableContinuousRun;
  
  public $enablePredeploymentRun;
  
  public $testCases;

  
  public function setEnableContinuousRun($enableContinuousRun)
  {
    $this->enableContinuousRun = $enableContinuousRun;
  }
  
  public function getEnableContinuousRun()
  {
    return $this->enableContinuousRun;
  }
  
  public function setEnablePredeploymentRun($enablePredeploymentRun)
  {
    $this->enablePredeploymentRun = $enablePredeploymentRun;
  }
  
  public function getEnablePredeploymentRun()
  {
    return $this->enablePredeploymentRun;
  }
  
  public function setTestCases($testCases)
  {
    $this->testCases = $testCases;
  }
  
  public function getTestCases()
  {
    return $this->testCases;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1EnvironmentTestCasesConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1EnvironmentTestCasesConfig');
