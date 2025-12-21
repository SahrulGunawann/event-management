<?php


namespace Google\Service\SecureSourceManager;

class Review extends \Google\Model
{
  
  public const ACTION_TYPE_ACTION_TYPE_UNSPECIFIED = 'ACTION_TYPE_UNSPECIFIED';
  
  public const ACTION_TYPE_COMMENT = 'COMMENT';
  
  public const ACTION_TYPE_CHANGE_REQUESTED = 'CHANGE_REQUESTED';
  
  public const ACTION_TYPE_APPROVED = 'APPROVED';
  
  public $actionType;
  
  public $body;
  
  public $effectiveCommitSha;

  
  public function setActionType($actionType)
  {
    $this->actionType = $actionType;
  }
  
  public function getActionType()
  {
    return $this->actionType;
  }
  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setEffectiveCommitSha($effectiveCommitSha)
  {
    $this->effectiveCommitSha = $effectiveCommitSha;
  }
  
  public function getEffectiveCommitSha()
  {
    return $this->effectiveCommitSha;
  }
}


class_alias(Review::class, 'Google_Service_SecureSourceManager_Review');
