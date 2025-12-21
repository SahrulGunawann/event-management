<?php


namespace Google\Service\CloudBuild;

class GitLabRepositoryId extends \Google\Model
{
  
  public $id;
  
  public $webhookId;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(GitLabRepositoryId::class, 'Google_Service_CloudBuild_GitLabRepositoryId');
