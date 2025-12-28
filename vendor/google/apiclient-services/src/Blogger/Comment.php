<?php


namespace Google\Service\Blogger;

class Comment extends \Google\Model
{
  public const STATUS_LIVE = 'LIVE';
  public const STATUS_EMPTIED = 'EMPTIED';
  public const STATUS_PENDING = 'PENDING';
  public const STATUS_SPAM = 'SPAM';
  protected $authorType = CommentAuthor::class;
  protected $authorDataType = '';
  protected $blogType = CommentBlog::class;
  protected $blogDataType = '';
  
  public $content;
  
  public $id;
  protected $inReplyToType = CommentInReplyTo::class;
  protected $inReplyToDataType = '';
  
  public $kind;
  protected $postType = CommentPost::class;
  protected $postDataType = '';
  
  public $published;
  
  public $selfLink;
  
  public $status;
  
  public $updated;

  
  public function setAuthor(CommentAuthor $author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setBlog(CommentBlog $blog)
  {
    $this->blog = $blog;
  }
  
  public function getBlog()
  {
    return $this->blog;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInReplyTo(CommentInReplyTo $inReplyTo)
  {
    $this->inReplyTo = $inReplyTo;
  }
  
  public function getInReplyTo()
  {
    return $this->inReplyTo;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPost(CommentPost $post)
  {
    $this->post = $post;
  }
  
  public function getPost()
  {
    return $this->post;
  }
  
  public function setPublished($published)
  {
    $this->published = $published;
  }
  
  public function getPublished()
  {
    return $this->published;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUpdated($updated)
  {
    $this->updated = $updated;
  }
  
  public function getUpdated()
  {
    return $this->updated;
  }
}


class_alias(Comment::class, 'Google_Service_Blogger_Comment');
