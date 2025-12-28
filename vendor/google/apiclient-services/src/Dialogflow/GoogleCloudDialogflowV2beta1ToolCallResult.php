<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1ToolCallResult extends \Google\Model
{
  
  public $action;
  
  public $answerRecord;
  
  public $content;
  
  public $createTime;
  protected $errorType = GoogleCloudDialogflowV2beta1ToolCallResultError::class;
  protected $errorDataType = '';
  
  public $rawContent;
  
  public $tool;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setError(GoogleCloudDialogflowV2beta1ToolCallResultError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setRawContent($rawContent)
  {
    $this->rawContent = $rawContent;
  }
  
  public function getRawContent()
  {
    return $this->rawContent;
  }
  
  public function setTool($tool)
  {
    $this->tool = $tool;
  }
  
  public function getTool()
  {
    return $this->tool;
  }
}


class_alias(GoogleCloudDialogflowV2beta1ToolCallResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1ToolCallResult');
