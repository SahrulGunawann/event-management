<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3PlaybookOutput extends \Google\Model
{
  
  public $executionSummary;

  
  public function setExecutionSummary($executionSummary)
  {
    $this->executionSummary = $executionSummary;
  }
  
  public function getExecutionSummary()
  {
    return $this->executionSummary;
  }
}


class_alias(GoogleCloudDialogflowCxV3PlaybookOutput::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3PlaybookOutput');
