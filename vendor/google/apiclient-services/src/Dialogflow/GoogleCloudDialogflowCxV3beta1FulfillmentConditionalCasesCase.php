<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCasesCase extends \Google\Collection
{
  protected $collection_key = 'caseContent';
  protected $caseContentType = GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCasesCaseCaseContent::class;
  protected $caseContentDataType = 'array';
  
  public $condition;

  
  public function setCaseContent($caseContent)
  {
    $this->caseContent = $caseContent;
  }
  
  public function getCaseContent()
  {
    return $this->caseContent;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCasesCase::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCasesCase');
