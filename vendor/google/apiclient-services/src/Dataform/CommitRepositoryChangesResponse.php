<?php


namespace Google\Service\Dataform;

class CommitRepositoryChangesResponse extends \Google\Model
{
  
  public $commitSha;

  
  public function setCommitSha($commitSha)
  {
    $this->commitSha = $commitSha;
  }
  
  public function getCommitSha()
  {
    return $this->commitSha;
  }
}


class_alias(CommitRepositoryChangesResponse::class, 'Google_Service_Dataform_CommitRepositoryChangesResponse');
