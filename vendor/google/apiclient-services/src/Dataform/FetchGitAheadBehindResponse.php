<?php


namespace Google\Service\Dataform;

class FetchGitAheadBehindResponse extends \Google\Model
{
  
  public $commitsAhead;
  
  public $commitsBehind;

  
  public function setCommitsAhead($commitsAhead)
  {
    $this->commitsAhead = $commitsAhead;
  }
  
  public function getCommitsAhead()
  {
    return $this->commitsAhead;
  }
  
  public function setCommitsBehind($commitsBehind)
  {
    $this->commitsBehind = $commitsBehind;
  }
  
  public function getCommitsBehind()
  {
    return $this->commitsBehind;
  }
}


class_alias(FetchGitAheadBehindResponse::class, 'Google_Service_Dataform_FetchGitAheadBehindResponse');
