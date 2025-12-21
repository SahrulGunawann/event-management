<?php


namespace Google\Service\NetworkServices;

class WasmPlugin extends \Google\Collection
{
  protected $collection_key = 'usedBy';
  
  public $createTime;
  
  public $description;
  
  public $labels;
  protected $logConfigType = WasmPluginLogConfig::class;
  protected $logConfigDataType = '';
  
  public $mainVersionId;
  
  public $name;
  
  public $updateTime;
  protected $usedByType = WasmPluginUsedBy::class;
  protected $usedByDataType = 'array';
  protected $versionsType = WasmPluginVersionDetails::class;
  protected $versionsDataType = 'map';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLogConfig(WasmPluginLogConfig $logConfig)
  {
    $this->logConfig = $logConfig;
  }
  
  public function getLogConfig()
  {
    return $this->logConfig;
  }
  
  public function setMainVersionId($mainVersionId)
  {
    $this->mainVersionId = $mainVersionId;
  }
  
  public function getMainVersionId()
  {
    return $this->mainVersionId;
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
  
  public function setUsedBy($usedBy)
  {
    $this->usedBy = $usedBy;
  }
  
  public function getUsedBy()
  {
    return $this->usedBy;
  }
  
  public function setVersions($versions)
  {
    $this->versions = $versions;
  }
  
  public function getVersions()
  {
    return $this->versions;
  }
}


class_alias(WasmPlugin::class, 'Google_Service_NetworkServices_WasmPlugin');
