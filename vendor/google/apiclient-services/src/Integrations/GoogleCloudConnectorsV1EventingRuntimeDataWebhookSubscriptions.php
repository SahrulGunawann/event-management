<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1EventingRuntimeDataWebhookSubscriptions extends \Google\Collection
{
  protected $collection_key = 'webhookData';
  protected $webhookDataType = GoogleCloudConnectorsV1EventingRuntimeDataWebhookData::class;
  protected $webhookDataDataType = 'array';

  
  public function setWebhookData($webhookData)
  {
    $this->webhookData = $webhookData;
  }
  
  public function getWebhookData()
  {
    return $this->webhookData;
  }
}


class_alias(GoogleCloudConnectorsV1EventingRuntimeDataWebhookSubscriptions::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1EventingRuntimeDataWebhookSubscriptions');
