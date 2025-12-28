<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ConversationTurnVirtualAgentOutput extends \Google\Collection
{
  protected $collection_key = 'textResponses';
  protected $currentPageType = GoogleCloudDialogflowCxV3beta1Page::class;
  protected $currentPageDataType = '';
  
  public $diagnosticInfo;
  protected $differencesType = GoogleCloudDialogflowCxV3beta1TestRunDifference::class;
  protected $differencesDataType = 'array';
  
  public $sessionParameters;
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';
  protected $textResponsesType = GoogleCloudDialogflowCxV3beta1ResponseMessageText::class;
  protected $textResponsesDataType = 'array';
  protected $triggeredIntentType = GoogleCloudDialogflowCxV3beta1Intent::class;
  protected $triggeredIntentDataType = '';

  
  public function setCurrentPage(GoogleCloudDialogflowCxV3beta1Page $currentPage)
  {
    $this->currentPage = $currentPage;
  }
  
  public function getCurrentPage()
  {
    return $this->currentPage;
  }
  
  public function setDiagnosticInfo($diagnosticInfo)
  {
    $this->diagnosticInfo = $diagnosticInfo;
  }
  
  public function getDiagnosticInfo()
  {
    return $this->diagnosticInfo;
  }
  
  public function setDifferences($differences)
  {
    $this->differences = $differences;
  }
  
  public function getDifferences()
  {
    return $this->differences;
  }
  
  public function setSessionParameters($sessionParameters)
  {
    $this->sessionParameters = $sessionParameters;
  }
  
  public function getSessionParameters()
  {
    return $this->sessionParameters;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTextResponses($textResponses)
  {
    $this->textResponses = $textResponses;
  }
  
  public function getTextResponses()
  {
    return $this->textResponses;
  }
  
  public function setTriggeredIntent(GoogleCloudDialogflowCxV3beta1Intent $triggeredIntent)
  {
    $this->triggeredIntent = $triggeredIntent;
  }
  
  public function getTriggeredIntent()
  {
    return $this->triggeredIntent;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ConversationTurnVirtualAgentOutput::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ConversationTurnVirtualAgentOutput');
