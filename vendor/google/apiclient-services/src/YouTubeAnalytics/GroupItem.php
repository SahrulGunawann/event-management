<?php


namespace Google\Service\YouTubeAnalytics;

class GroupItem extends \Google\Model
{
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $etag;
  
  public $groupId;
  
  public $id;
  
  public $kind;
  protected $resourceType = GroupItemResource::class;
  protected $resourceDataType = '';

  
  public function setErrors(Errors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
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
  
  public function setResource(GroupItemResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GroupItem::class, 'Google_Service_YouTubeAnalytics_GroupItem');
