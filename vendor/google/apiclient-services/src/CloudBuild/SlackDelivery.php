<?php


namespace Google\Service\CloudBuild;

class SlackDelivery extends \Google\Model
{
  protected $webhookUriType = NotifierSecretRef::class;
  protected $webhookUriDataType = '';
  public $webhookUri;

  
  public function setWebhookUri(NotifierSecretRef $webhookUri)
  {
    $this->webhookUri = $webhookUri;
  }
  
  public function getWebhookUri()
  {
    return $this->webhookUri;
  }
}


class_alias(SlackDelivery::class, 'Google_Service_CloudBuild_SlackDelivery');
