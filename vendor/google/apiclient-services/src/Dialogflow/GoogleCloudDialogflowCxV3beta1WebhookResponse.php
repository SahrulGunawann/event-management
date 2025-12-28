<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1WebhookResponse extends \Google\Model
{
  protected $fulfillmentResponseType = GoogleCloudDialogflowCxV3beta1WebhookResponseFulfillmentResponse::class;
  protected $fulfillmentResponseDataType = '';
  protected $pageInfoType = GoogleCloudDialogflowCxV3beta1PageInfo::class;
  protected $pageInfoDataType = '';
  
  public $payload;
  protected $sessionInfoType = GoogleCloudDialogflowCxV3beta1SessionInfo::class;
  protected $sessionInfoDataType = '';
  
  public $targetFlow;
  
  public $targetPage;

  
  public function setFulfillmentResponse(GoogleCloudDialogflowCxV3beta1WebhookResponseFulfillmentResponse $fulfillmentResponse)
  {
    $this->fulfillmentResponse = $fulfillmentResponse;
  }
  
  public function getFulfillmentResponse()
  {
    return $this->fulfillmentResponse;
  }
  
  public function setPageInfo(GoogleCloudDialogflowCxV3beta1PageInfo $pageInfo)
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
  
  public function setSessionInfo(GoogleCloudDialogflowCxV3beta1SessionInfo $sessionInfo)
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


class_alias(GoogleCloudDialogflowCxV3beta1WebhookResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1WebhookResponse');
