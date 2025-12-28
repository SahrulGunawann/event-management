<?php


namespace Google\Service\SecureSourceManager;

class Comment extends \Google\Model
{
  
  public $body;

  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
}


class_alias(Comment::class, 'Google_Service_SecureSourceManager_Comment');
