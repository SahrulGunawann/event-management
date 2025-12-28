<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1EventingRuntimeData extends \Google\Model
{
  
  public $eventsListenerEndpoint;
  
  public $eventsListenerPscSa;
  protected $statusType = GoogleCloudConnectorsV1EventingStatus::class;
  protected $statusDataType = '';
  protected $webhookDataType = GoogleCloudConnectorsV1EventingRuntimeDataWebhookData::class;
  protected $webhookDataDataType = '';
  protected $webhookSubscriptionsType = GoogleCloudConnectorsV1EventingRuntimeDataWebhookSubscriptions::class;
  protected $webhookSubscriptionsDataType = '';

  
  public function setEventsListenerEndpoint($eventsListenerEndpoint)
  {
    $this->eventsListenerEndpoint = $eventsListenerEndpoint;
  }
  
  public function getEventsListenerEndpoint()
  {
    return $this->eventsListenerEndpoint;
  }
  
  public function setEventsListenerPscSa($eventsListenerPscSa)
  {
    $this->eventsListenerPscSa = $eventsListenerPscSa;
  }
  
  public function getEventsListenerPscSa()
  {
    return $this->eventsListenerPscSa;
  }
  
  public function setStatus(GoogleCloudConnectorsV1EventingStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setWebhookData(GoogleCloudConnectorsV1EventingRuntimeDataWebhookData $webhookData)
  {
    $this->webhookData = $webhookData;
  }
  
  public function getWebhookData()
  {
    return $this->webhookData;
  }
  
  public function setWebhookSubscriptions(GoogleCloudConnectorsV1EventingRuntimeDataWebhookSubscriptions $webhookSubscriptions)
  {
    $this->webhookSubscriptions = $webhookSubscriptions;
  }
  
  public function getWebhookSubscriptions()
  {
    return $this->webhookSubscriptions;
  }
}


class_alias(GoogleCloudConnectorsV1EventingRuntimeData::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1EventingRuntimeData');
