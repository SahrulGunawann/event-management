<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DeployFlowMetadata extends \Google\Collection
{
  protected $collection_key = 'testErrors';
  protected $testErrorsType = GoogleCloudDialogflowCxV3TestError::class;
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


class_alias(GoogleCloudDialogflowCxV3DeployFlowMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DeployFlowMetadata');
