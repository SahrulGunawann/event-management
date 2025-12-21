<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1RuleEngineOutput extends \Google\Model
{
  protected $actionExecutorOutputType = GoogleCloudContentwarehouseV1ActionExecutorOutput::class;
  protected $actionExecutorOutputDataType = '';
  
  public $documentName;
  protected $ruleEvaluatorOutputType = GoogleCloudContentwarehouseV1RuleEvaluatorOutput::class;
  protected $ruleEvaluatorOutputDataType = '';

  
  public function setActionExecutorOutput(GoogleCloudContentwarehouseV1ActionExecutorOutput $actionExecutorOutput)
  {
    $this->actionExecutorOutput = $actionExecutorOutput;
  }
  
  public function getActionExecutorOutput()
  {
    return $this->actionExecutorOutput;
  }
  
  public function setDocumentName($documentName)
  {
    $this->documentName = $documentName;
  }
  
  public function getDocumentName()
  {
    return $this->documentName;
  }
  
  public function setRuleEvaluatorOutput(GoogleCloudContentwarehouseV1RuleEvaluatorOutput $ruleEvaluatorOutput)
  {
    $this->ruleEvaluatorOutput = $ruleEvaluatorOutput;
  }
  
  public function getRuleEvaluatorOutput()
  {
    return $this->ruleEvaluatorOutput;
  }
}


class_alias(GoogleCloudContentwarehouseV1RuleEngineOutput::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1RuleEngineOutput');
