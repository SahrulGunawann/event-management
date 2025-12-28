<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1EnvironmentWebhookConfig extends \Google\Collection
{
  protected $collection_key = 'webhookOverrides';
  protected $webhookOverridesType = GoogleCloudDialogflowCxV3beta1Webhook::class;
  protected $webhookOverridesDataType = 'array';

  
  public function setWebhookOverrides($webhookOverrides)
  {
    $this->webhookOverrides = $webhookOverrides;
  }
  
  public function getWebhookOverrides()
  {
    return $this->webhookOverrides;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1EnvironmentWebhookConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1EnvironmentWebhookConfig');
