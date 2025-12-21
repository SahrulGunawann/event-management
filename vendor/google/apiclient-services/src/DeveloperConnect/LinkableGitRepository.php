<?php


namespace Google\Service\DeveloperConnect;

class LinkableGitRepository extends \Google\Model
{
  
  public $cloneUri;

  
  public function setCloneUri($cloneUri)
  {
    $this->cloneUri = $cloneUri;
  }
  
  public function getCloneUri()
  {
    return $this->cloneUri;
  }
}


class_alias(LinkableGitRepository::class, 'Google_Service_DeveloperConnect_LinkableGitRepository');
