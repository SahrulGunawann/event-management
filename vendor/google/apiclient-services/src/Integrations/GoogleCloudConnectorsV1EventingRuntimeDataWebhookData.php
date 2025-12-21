<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1EventingRuntimeDataWebhookData extends \Google\Collection
{
  protected $collection_key = 'additionalVariables';
  protected $additionalVariablesType = GoogleCloudConnectorsV1ConfigVariable::class;
  protected $additionalVariablesDataType = 'array';
  
  public $createTime;
  
  public $id;
  
  public $name;
  
  public $nextRefreshTime;
  
  public $updateTime;

  
  public function setAdditionalVariables($additionalVariables)
  {
    $this->additionalVariables = $additionalVariables;
  }
  
  public function getAdditionalVariables()
  {
    return $this->additionalVariables;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNextRefreshTime($nextRefreshTime)
  {
    $this->nextRefreshTime = $nextRefreshTime;
  }
  
  public function getNextRefreshTime()
  {
    return $this->nextRefreshTime;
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


class_alias(GoogleCloudConnectorsV1EventingRuntimeDataWebhookData::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1EventingRuntimeDataWebhookData');
