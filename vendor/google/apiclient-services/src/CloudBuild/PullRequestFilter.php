<?php


namespace Google\Service\CloudBuild;

class PullRequestFilter extends \Google\Model
{
  
  public $branch;
  
  public $commentControl;
  
  public $invertRegex;

  
  public function setBranch($branch)
  {
    $this->branch = $branch;
  }
  
  public function getBranch()
  {
    return $this->branch;
  }
  
  public function setCommentControl($commentControl)
  {
    $this->commentControl = $commentControl;
  }
  
  public function getCommentControl()
  {
    return $this->commentControl;
  }
  
  public function setInvertRegex($invertRegex)
  {
    $this->invertRegex = $invertRegex;
  }
  
  public function getInvertRegex()
  {
    return $this->invertRegex;
  }
}


class_alias(PullRequestFilter::class, 'Google_Service_CloudBuild_PullRequestFilter');
