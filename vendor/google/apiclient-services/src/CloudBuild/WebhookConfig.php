<?php


namespace Google\Service\CloudBuild;

class WebhookConfig extends \Google\Model
{
  
  public $secret;
  
  public $state;

  
  public function setSecret($secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(WebhookConfig::class, 'Google_Service_CloudBuild_WebhookConfig');
