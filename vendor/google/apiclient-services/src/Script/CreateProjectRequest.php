<?php


namespace Google\Service\Script;

class CreateProjectRequest extends \Google\Model
{
  
  public $parentId;
  
  public $title;

  
  public function setParentId($parentId)
  {
    $this->parentId = $parentId;
  }
  
  public function getParentId()
  {
    return $this->parentId;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(CreateProjectRequest::class, 'Google_Service_Script_CreateProjectRequest');
