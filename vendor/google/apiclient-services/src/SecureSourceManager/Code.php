<?php


namespace Google\Service\SecureSourceManager;

class Code extends \Google\Model
{
  
  public $body;
  
  public $effectiveCommitSha;
  
  public $effectiveRootComment;
  protected $positionType = Position::class;
  protected $positionDataType = '';
  
  public $reply;
  
  public $resolved;

  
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
  
  public function setEffectiveRootComment($effectiveRootComment)
  {
    $this->effectiveRootComment = $effectiveRootComment;
  }
  
  public function getEffectiveRootComment()
  {
    return $this->effectiveRootComment;
  }
  
  public function setPosition(Position $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setReply($reply)
  {
    $this->reply = $reply;
  }
  
  public function getReply()
  {
    return $this->reply;
  }
  
  public function setResolved($resolved)
  {
    $this->resolved = $resolved;
  }
  
  public function getResolved()
  {
    return $this->resolved;
  }
}


class_alias(Code::class, 'Google_Service_SecureSourceManager_Code');
