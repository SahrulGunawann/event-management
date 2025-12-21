<?php


namespace Google\Service\SecureSourceManager;

class Branch extends \Google\Model
{
  
  public $ref;
  
  public $sha;

  
  public function setRef($ref)
  {
    $this->ref = $ref;
  }
  
  public function getRef()
  {
    return $this->ref;
  }
  
  public function setSha($sha)
  {
    $this->sha = $sha;
  }
  
  public function getSha()
  {
    return $this->sha;
  }
}


class_alias(Branch::class, 'Google_Service_SecureSourceManager_Branch');
