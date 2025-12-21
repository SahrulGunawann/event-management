<?php


namespace Google\Service\Drive;

class Comment extends \Google\Collection
{
  protected $collection_key = 'replies';
  
  public $anchor;
  
  public $assigneeEmailAddress;
  protected $authorType = User::class;
  protected $authorDataType = '';
  
  public $content;
  
  public $createdTime;
  
  public $deleted;
  
  public $htmlContent;
  
  public $id;
  
  public $kind;
  
  public $mentionedEmailAddresses;
  
  public $modifiedTime;
  protected $quotedFileContentType = CommentQuotedFileContent::class;
  protected $quotedFileContentDataType = '';
  protected $repliesType = Reply::class;
  protected $repliesDataType = 'array';
  
  public $resolved;

  
  public function setAnchor($anchor)
  {
    $this->anchor = $anchor;
  }
  
  public function getAnchor()
  {
    return $this->anchor;
  }
  
  public function setAssigneeEmailAddress($assigneeEmailAddress)
  {
    $this->assigneeEmailAddress = $assigneeEmailAddress;
  }
  
  public function getAssigneeEmailAddress()
  {
    return $this->assigneeEmailAddress;
  }
  
  public function setAuthor(User $author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setCreatedTime($createdTime)
  {
    $this->createdTime = $createdTime;
  }
  
  public function getCreatedTime()
  {
    return $this->createdTime;
  }
  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setHtmlContent($htmlContent)
  {
    $this->htmlContent = $htmlContent;
  }
  
  public function getHtmlContent()
  {
    return $this->htmlContent;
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
  
  public function setMentionedEmailAddresses($mentionedEmailAddresses)
  {
    $this->mentionedEmailAddresses = $mentionedEmailAddresses;
  }
  
  public function getMentionedEmailAddresses()
  {
    return $this->mentionedEmailAddresses;
  }
  
  public function setModifiedTime($modifiedTime)
  {
    $this->modifiedTime = $modifiedTime;
  }
  
  public function getModifiedTime()
  {
    return $this->modifiedTime;
  }
  
  public function setQuotedFileContent(CommentQuotedFileContent $quotedFileContent)
  {
    $this->quotedFileContent = $quotedFileContent;
  }
  
  public function getQuotedFileContent()
  {
    return $this->quotedFileContent;
  }
  
  public function setReplies($replies)
  {
    $this->replies = $replies;
  }
  
  public function getReplies()
  {
    return $this->replies;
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


class_alias(Comment::class, 'Google_Service_Drive_Comment');
