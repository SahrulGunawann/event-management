<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1DeployFlowMetadata extends \Google\Collection
{
  protected $collection_key = 'testErrors';
  protected $testErrorsType = GoogleCloudDialogflowCxV3beta1TestError::class;
  protected $testErrorsDataType = 'array';

  
  public function setTestErrors($testErrors)
  {
    $this->testErrors = $testErrors;
  }
  
  public function getTestErrors()
  {
    return $this->testErrors;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1DeployFlowMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1DeployFlowMetadata');
