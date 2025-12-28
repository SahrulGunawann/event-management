<?php


namespace Google\Service\Script;

class Project extends \Google\Model
{
  
  public $createTime;
  protected $creatorType = GoogleAppsScriptTypeUser::class;
  protected $creatorDataType = '';
  protected $lastModifyUserType = GoogleAppsScriptTypeUser::class;
  protected $lastModifyUserDataType = '';
  
  public $parentId;
  
  public $scriptId;
  
  public $title;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator(GoogleAppsScriptTypeUser $creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setLastModifyUser(GoogleAppsScriptTypeUser $lastModifyUser)
  {
    $this->lastModifyUser = $lastModifyUser;
  }
  
  public function getLastModifyUser()
  {
    return $this->lastModifyUser;
  }
  
  public function setParentId($parentId)
  {
    $this->parentId = $parentId;
  }
  
  public function getParentId()
  {
    return $this->parentId;
  }
  
  public function setScriptId($scriptId)
  {
    $this->scriptId = $scriptId;
  }
  
  public function getScriptId()
  {
    return $this->scriptId;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(Project::class, 'Google_Service_Script_Project');
