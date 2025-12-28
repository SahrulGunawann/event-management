<?php


namespace Google\Service\BeyondCorp;

class ClientGateway extends \Google\Model
{
  
  public $clientConnectorService;
  
  public $createTime;
  
  public $id;
  
  public $name;
  
  public $state;
  
  public $updateTime;

  
  public function setClientConnectorService($clientConnectorService)
  {
    $this->clientConnectorService = $clientConnectorService;
  }
  
  public function getClientConnectorService()
  {
    return $this->clientConnectorService;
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(ClientGateway::class, 'Google_Service_BeyondCorp_ClientGateway');
