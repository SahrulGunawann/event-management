<?php


namespace Google\Service\Dataform;

class CommitWorkspaceChangesRequest extends \Google\Collection
{
  protected $collection_key = 'paths';
  protected $authorType = CommitAuthor::class;
  protected $authorDataType = '';
  
  public $commitMessage;
  
  public $paths;

  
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
  
  public function setPaths($paths)
  {
    $this->paths = $paths;
  }
  
  public function getPaths()
  {
    return $this->paths;
  }
}


class_alias(CommitWorkspaceChangesRequest::class, 'Google_Service_Dataform_CommitWorkspaceChangesRequest');
