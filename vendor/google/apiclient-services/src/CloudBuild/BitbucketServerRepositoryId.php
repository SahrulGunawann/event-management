<?php


namespace Google\Service\CloudBuild;

class BitbucketServerRepositoryId extends \Google\Model
{
  
  public $projectKey;
  
  public $repoSlug;
  
  public $webhookId;

  
  public function setProjectKey($projectKey)
  {
    $this->projectKey = $projectKey;
  }
  
  public function getProjectKey()
  {
    return $this->projectKey;
  }
  
  public function setRepoSlug($repoSlug)
  {
    $this->repoSlug = $repoSlug;
  }
  
  public function getRepoSlug()
  {
    return $this->repoSlug;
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


class_alias(BitbucketServerRepositoryId::class, 'Google_Service_CloudBuild_BitbucketServerRepositoryId');
