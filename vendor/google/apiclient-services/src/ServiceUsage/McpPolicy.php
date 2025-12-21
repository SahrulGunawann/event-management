<?php


namespace Google\Service\ServiceUsage;

class McpPolicy extends \Google\Collection
{
  protected $collection_key = 'mcpEnableRules';
  
  public $createTime;
  
  public $etag;
  protected $mcpEnableRulesType = McpEnableRule::class;
  protected $mcpEnableRulesDataType = 'array';
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setMcpEnableRules($mcpEnableRules)
  {
    $this->mcpEnableRules = $mcpEnableRules;
  }
  
  public function getMcpEnableRules()
  {
    return $this->mcpEnableRules;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(McpPolicy::class, 'Google_Service_ServiceUsage_McpPolicy');
