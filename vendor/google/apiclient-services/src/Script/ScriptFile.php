<?php


namespace Google\Service\Script;

class ScriptFile extends \Google\Model
{
  
  public const TYPE_ENUM_TYPE_UNSPECIFIED = 'ENUM_TYPE_UNSPECIFIED';
  
  public const TYPE_SERVER_JS = 'SERVER_JS';
  
  public const TYPE_HTML = 'HTML';
  
  public const TYPE_JSON = 'JSON';
  
  public $createTime;
  protected $functionSetType = GoogleAppsScriptTypeFunctionSet::class;
  protected $functionSetDataType = '';
  protected $lastModifyUserType = GoogleAppsScriptTypeUser::class;
  protected $lastModifyUserDataType = '';
  
  public $name;
  
  public $source;
  
  public $type;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFunctionSet(GoogleAppsScriptTypeFunctionSet $functionSet)
  {
    $this->functionSet = $functionSet;
  }
  
  public function getFunctionSet()
  {
    return $this->functionSet;
  }
  
  public function setLastModifyUser(GoogleAppsScriptTypeUser $lastModifyUser)
  {
    $this->lastModifyUser = $lastModifyUser;
  }
  
  public function getLastModifyUser()
  {
    return $this->lastModifyUser;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(ScriptFile::class, 'Google_Service_Script_ScriptFile');
