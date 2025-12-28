<?php


namespace Google\Service\Dataform;

class CommitLogEntry extends \Google\Model
{
  protected $authorType = CommitAuthor::class;
  protected $authorDataType = '';
  
  public $commitMessage;
  
  public $commitSha;
  
  public $commitTime;

  
  public function setAuthor(CommitAuthor $author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setCommitMessage($commitMessage)
  {
    $this->commitMessage = $commitMessage;
  }
  
  public function getCommitMessage()
  {
    return $this->commitMessage;
  }
  
  public function setCommitSha($commitSha)
  {
    $this->commitSha = $commitSha;
  }
  
  public function getCommitSha()
  {
    return $this->commitSha;
  }
  
  public function setCommitTime($commitTime)
  {
    $this->commitTime = $commitTime;
  }
  
  public function getCommitTime()
  {
    return $this->commitTime;
  }
}


class_alias(CommitLogEntry::class, 'Google_Service_Dataform_CommitLogEntry');
