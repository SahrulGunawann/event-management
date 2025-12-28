<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaAgentFlow extends \Google\Model
{
  
  public $createTime;
  
  public $creator;
  
  public $description;
  
  public $displayName;
  
  public $flowConfig;
  
  public $name;
  
  public $noCodeAgent;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFlowConfig($flowConfig)
  {
    $this->flowConfig = $flowConfig;
  }
  
  public function getFlowConfig()
  {
    return $this->flowConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNoCodeAgent($noCodeAgent)
  {
    $this->noCodeAgent = $noCodeAgent;
  }
  
  public function getNoCodeAgent()
  {
    return $this->noCodeAgent;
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


class_alias(GoogleCloudIntegrationsV1alphaAgentFlow::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaAgentFlow');
