<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3AgentValidationResult extends \Google\Collection
{
  protected $collection_key = 'flowValidationResults';
  protected $flowValidationResultsType = GoogleCloudDialogflowCxV3FlowValidationResult::class;
  protected $flowValidationResultsDataType = 'array';
  
  public $name;

  
  public function setFlowValidationResults($flowValidationResults)
  {
    $this->flowValidationResults = $flowValidationResults;
  }
  
  public function getFlowValidationResults()
  {
    return $this->flowValidationResults;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDialogflowCxV3AgentValidationResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3AgentValidationResult');
