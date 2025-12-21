<?php


namespace Google\Service\MyBusinessQA;

class Answer extends \Google\Model
{
  protected $authorType = Author::class;
  protected $authorDataType = '';
  
  public $createTime;
  
  public $name;
  
  public $text;
  
  public $updateTime;
  
  public $upvoteCount;

  
  public function setAuthor(Author $author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpvoteCount($upvoteCount)
  {
    $this->upvoteCount = $upvoteCount;
  }
  
  public function getUpvoteCount()
  {
    return $this->upvoteCount;
  }
}


class_alias(Answer::class, 'Google_Service_MyBusinessQA_Answer');
