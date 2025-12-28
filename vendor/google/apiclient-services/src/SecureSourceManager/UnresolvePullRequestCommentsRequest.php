<?php


namespace Google\Service\SecureSourceManager;

class UnresolvePullRequestCommentsRequest extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $autoFill;
  
  public $names;

  
  public function setAutoFill($autoFill)
  {
    $this->autoFill = $autoFill;
  }
  
  public function getAutoFill()
  {
    return $this->autoFill;
  }
  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(UnresolvePullRequestCommentsRequest::class, 'Google_Service_SecureSourceManager_UnresolvePullRequestCommentsRequest');
