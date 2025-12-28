<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3WebhookResponse extends \Google\Model
{
  protected $fulfillmentResponseType = GoogleCloudDialogflowCxV3WebhookResponseFulfillmentResponse::class;
  protected $fulfillmentResponseDataType = '';
  protected $pageInfoType = GoogleCloudDialogflowCxV3PageInfo::class;
  protected $pageInfoDataType = '';
  
  public $payload;
  protected $sessionInfoType = GoogleCloudDialogflowCxV3SessionInfo::class;
  protected $sessionInfoDataType = '';
  
  public $targetFlow;
  
  public $targetPage;

  
  public function setFulfillmentResponse(GoogleCloudDialogflowCxV3WebhookResponseFulfillmentResponse $fulfillmentResponse)
  {
    $this->fulfillmentResponse = $fulfillmentResponse;
  }
  
  public function getFulfillmentResponse()
  {
    return $this->fulfillmentResponse;
  }
  
  public function setPageInfo(GoogleCloudDialogflowCxV3PageInfo $pageInfo)
  {
    $this->pageInfo = $pageInfo;
  }
  
  public function getPageInfo()
  {
    return $this->pageInfo;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setSessionInfo(GoogleCloudDialogflowCxV3SessionInfo $sessionInfo)
  {
    $this->sessionInfo = $sessionInfo;
  }
  
  public function getSessionInfo()
  {
    return $this->sessionInfo;
  }
  
  public function setTargetFlow($targetFlow)
  {
    $this->targetFlow = $targetFlow;
  }
  
  public function getTargetFlow()
  {
    return $this->targetFlow;
  }
  
  public function setTargetPage($targetPage)
  {
    $this->targetPage = $targetPage;
  }
  
  public function getTargetPage()
  {
    return $this->targetPage;
  }
}


class_alias(GoogleCloudDialogflowCxV3WebhookResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3WebhookResponse');
