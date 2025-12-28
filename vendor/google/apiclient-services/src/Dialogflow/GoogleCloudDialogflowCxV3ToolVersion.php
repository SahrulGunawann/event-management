<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolVersion extends \Google\Model
{
  
  public $createTime;
  
  public $displayName;
  
  public $name;
  protected $toolType = GoogleCloudDialogflowCxV3Tool::class;
  protected $toolDataType = '';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTool(GoogleCloudDialogflowCxV3Tool $tool)
  {
    $this->tool = $tool;
  }
  
  public function getTool()
  {
    return $this->tool;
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


class_alias(GoogleCloudDialogflowCxV3ToolVersion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolVersion');
