<?php


namespace Google\Service\Dataform;

class PullGitCommitsRequest extends \Google\Model
{
  protected $authorType = CommitAuthor::class;
  protected $authorDataType = '';
  
  public $remoteBranch;

  
  public function setAuthor(CommitAuthor $author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setRemoteBranch($remoteBranch)
  {
    $this->remoteBranch = $remoteBranch;
  }
  
  public function getRemoteBranch()
  {
    return $this->remoteBranch;
  }
}


class_alias(PullGitCommitsRequest::class, 'Google_Service_Dataform_PullGitCommitsRequest');
