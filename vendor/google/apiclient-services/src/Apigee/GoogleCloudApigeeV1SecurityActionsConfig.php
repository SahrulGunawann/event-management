<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityActionsConfig extends \Google\Model
{
  
  public $enabled;
  
  public $name;
  
  public $updateTime;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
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


class_alias(GoogleCloudApigeeV1SecurityActionsConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityActionsConfig');
