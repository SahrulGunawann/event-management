<?php


namespace Google\Service\Drive;

class Reply extends \Google\Collection
{
  protected $collection_key = 'mentionedEmailAddresses';
  
  public $action;
  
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

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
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
}


class_alias(Reply::class, 'Google_Service_Drive_Reply');
