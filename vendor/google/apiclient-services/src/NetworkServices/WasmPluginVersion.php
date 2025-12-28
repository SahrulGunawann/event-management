<?php


namespace Google\Service\NetworkServices;

class WasmPluginVersion extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $imageDigest;
  
  public $imageUri;
  
  public $labels;
  
  public $name;
  
  public $pluginConfigData;
  
  public $pluginConfigDigest;
  
  public $pluginConfigUri;
  
  public $updateTime;

  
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
  
  public function setImageDigest($imageDigest)
  {
    $this->imageDigest = $imageDigest;
  }
  
  public function getImageDigest()
  {
    return $this->imageDigest;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPluginConfigData($pluginConfigData)
  {
    $this->pluginConfigData = $pluginConfigData;
  }
  
  public function getPluginConfigData()
  {
    return $this->pluginConfigData;
  }
  
  public function setPluginConfigDigest($pluginConfigDigest)
  {
    $this->pluginConfigDigest = $pluginConfigDigest;
  }
  
  public function getPluginConfigDigest()
  {
    return $this->pluginConfigDigest;
  }
  
  public function setPluginConfigUri($pluginConfigUri)
  {
    $this->pluginConfigUri = $pluginConfigUri;
  }
  
  public function getPluginConfigUri()
  {
    return $this->pluginConfigUri;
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


class_alias(WasmPluginVersion::class, 'Google_Service_NetworkServices_WasmPluginVersion');
