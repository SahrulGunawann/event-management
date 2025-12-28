<?php


namespace Google\Service\Keep;

class Note extends \Google\Collection
{
  protected $collection_key = 'permissions';
  protected $attachmentsType = Attachment::class;
  protected $attachmentsDataType = 'array';
  protected $bodyType = Section::class;
  protected $bodyDataType = '';
  
  public $createTime;
  
  public $name;
  protected $permissionsType = Permission::class;
  protected $permissionsDataType = 'array';
  
  public $title;
  
  public $trashTime;
  
  public $trashed;
  
  public $updateTime;

  
  public function setAttachments($attachments)
  {
    $this->attachments = $attachments;
  }
  
  public function getAttachments()
  {
    return $this->attachments;
  }
  
  public function setBody(Section $body)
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTrashTime($trashTime)
  {
    $this->trashTime = $trashTime;
  }
  
  public function getTrashTime()
  {
    return $this->trashTime;
  }
  
  public function setTrashed($trashed)
  {
    $this->trashed = $trashed;
  }
  
  public function getTrashed()
  {
    return $this->trashed;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Note::class, 'Google_Service_Keep_Note');
