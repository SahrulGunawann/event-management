<?php


namespace Google\Service\Dataform;

class PushGitCommitsRequest extends \Google\Model
{
  
  public $remoteBranch;

  
  public function setRemoteBranch($remoteBranch)
  {
    $this->remoteBranch = $remoteBranch;
  }
  
  public function getRemoteBranch()
  {
    return $this->remoteBranch;
  }
}


class_alias(PushGitCommitsRequest::class, 'Google_Service_Dataform_PushGitCommitsRequest');
