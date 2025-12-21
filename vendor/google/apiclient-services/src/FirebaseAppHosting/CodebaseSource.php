<?php


namespace Google\Service\FirebaseAppHosting;

class CodebaseSource extends \Google\Model
{
  protected $authorType = UserMetadata::class;
  protected $authorDataType = '';
  
  public $branch;
  
  public $commit;
  
  public $commitMessage;
  
  public $commitTime;
  
  public $displayName;
  
  public $hash;
  
  public $uri;

  
  public function setAuthor(UserMetadata $author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setBranch($branch)
  {
    $this->branch = $branch;
  }
  
  public function getBranch()
  {
    return $this->branch;
  }
  
  public function setCommit($commit)
  {
    $this->commit = $commit;
  }
  
  public function getCommit()
  {
    return $this->commit;
  }
  
  public function setCommitMessage($commitMessage)
  {
    $this->commitMessage = $commitMessage;
  }
  
  public function getCommitMessage()
  {
    return $this->commitMessage;
  }
  
  public function setCommitTime($commitTime)
  {
    $this->commitTime = $commitTime;
  }
  
  public function getCommitTime()
  {
    return $this->commitTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHash($hash)
  {
    $this->hash = $hash;
  }
  
  public function getHash()
  {
    return $this->hash;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(CodebaseSource::class, 'Google_Service_FirebaseAppHosting_CodebaseSource');
