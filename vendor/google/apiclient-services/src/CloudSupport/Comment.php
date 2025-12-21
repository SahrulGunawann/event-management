<?php


namespace Google\Service\CloudSupport;

class Comment extends \Google\Model
{
  
  public $body;
  
  public $createTime;
  protected $creatorType = Actor::class;
  protected $creatorDataType = '';
  
  public $name;
  
  public $plainTextBody;

  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator(Actor $creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlainTextBody($plainTextBody)
  {
    $this->plainTextBody = $plainTextBody;
  }
  
  public function getPlainTextBody()
  {
    return $this->plainTextBody;
  }
}


class_alias(Comment::class, 'Google_Service_CloudSupport_Comment');
