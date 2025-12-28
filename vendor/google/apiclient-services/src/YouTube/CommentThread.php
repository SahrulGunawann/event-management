<?php


namespace Google\Service\YouTube;

class CommentThread extends \Google\Model
{
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $repliesType = CommentThreadReplies::class;
  protected $repliesDataType = '';
  protected $snippetType = CommentThreadSnippet::class;
  protected $snippetDataType = '';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setReplies(CommentThreadReplies $replies)
  {
    $this->replies = $replies;
  }
  
  public function getReplies()
  {
    return $this->replies;
  }
  
  public function setSnippet(CommentThreadSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(CommentThread::class, 'Google_Service_YouTube_CommentThread');
