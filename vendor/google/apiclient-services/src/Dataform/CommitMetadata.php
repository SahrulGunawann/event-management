<?php


namespace Google\Service\Dataform;

class CommitMetadata extends \Google\Model
{
  protected $authorType = CommitAuthor::class;
  protected $authorDataType = '';
  
  public $commitMessage;

  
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
}


class_alias(CommitMetadata::class, 'Google_Service_Dataform_CommitMetadata');
