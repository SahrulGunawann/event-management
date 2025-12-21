<?php


namespace Google\Service\CloudBuild;

class BitbucketServerSecrets extends \Google\Model
{
  
  public $adminAccessTokenVersionName;
  
  public $readAccessTokenVersionName;
  
  public $webhookSecretVersionName;

  
  public function setAdminAccessTokenVersionName($adminAccessTokenVersionName)
  {
    $this->adminAccessTokenVersionName = $adminAccessTokenVersionName;
  }
  
  public function getAdminAccessTokenVersionName()
  {
    return $this->adminAccessTokenVersionName;
  }
  
  public function setReadAccessTokenVersionName($readAccessTokenVersionName)
  {
    $this->readAccessTokenVersionName = $readAccessTokenVersionName;
  }
  
  public function getReadAccessTokenVersionName()
  {
    return $this->readAccessTokenVersionName;
  }
  
  public function setWebhookSecretVersionName($webhookSecretVersionName)
  {
    $this->webhookSecretVersionName = $webhookSecretVersionName;
  }
  
  public function getWebhookSecretVersionName()
  {
    return $this->webhookSecretVersionName;
  }
}


class_alias(BitbucketServerSecrets::class, 'Google_Service_CloudBuild_BitbucketServerSecrets');
