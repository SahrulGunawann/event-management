<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListWebhooksResponse extends \Google\Collection
{
  protected $collection_key = 'webhooks';
  
  public $nextPageToken;
  protected $webhooksType = GoogleCloudDialogflowCxV3Webhook::class;
  protected $webhooksDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWebhooks($webhooks)
  {
    $this->webhooks = $webhooks;
  }
  
  public function getWebhooks()
  {
    return $this->webhooks;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListWebhooksResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListWebhooksResponse');
