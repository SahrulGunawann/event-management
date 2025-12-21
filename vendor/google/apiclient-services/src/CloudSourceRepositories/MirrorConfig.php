<?php


namespace Google\Service\CloudSourceRepositories;

class MirrorConfig extends \Google\Model
{
  
  public $deployKeyId;
  
  public $url;
  
  public $webhookId;

  
  public function setDeployKeyId($deployKeyId)
  {
    $this->deployKeyId = $deployKeyId;
  }
  
  public function getDeployKeyId()
  {
    return $this->deployKeyId;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
  
  public function setWebhookId($webhookId)
  {
    $this->webhookId = $webhookId;
  }
  
  public function getWebhookId()
  {
    return $this->webhookId;
  }
}


class_alias(MirrorConfig::class, 'Google_Service_CloudSourceRepositories_MirrorConfig');
