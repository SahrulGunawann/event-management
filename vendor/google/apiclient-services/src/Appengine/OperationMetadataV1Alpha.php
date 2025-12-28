<?php


namespace Google\Service\Appengine;

class OperationMetadataV1Alpha extends \Google\Collection
{
  protected $collection_key = 'warning';
  protected $createVersionMetadataType = CreateVersionMetadataV1Alpha::class;
  protected $createVersionMetadataDataType = '';
  
  public $endTime;
  
  public $ephemeralMessage;
  
  public $insertTime;
  
  public $method;
  
  public $target;
  
  public $user;
  
  public $warning;

  
  public function setCreateVersionMetadata(CreateVersionMetadataV1Alpha $createVersionMetadata)
  {
    $this->createVersionMetadata = $createVersionMetadata;
  }
  
  public function getCreateVersionMetadata()
  {
    return $this->createVersionMetadata;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEphemeralMessage($ephemeralMessage)
  {
    $this->ephemeralMessage = $ephemeralMessage;
  }
  
  public function getEphemeralMessage()
  {
    return $this->ephemeralMessage;
  }
  
  public function setInsertTime($insertTime)
  {
    $this->insertTime = $insertTime;
  }
  
  public function getInsertTime()
  {
    return $this->insertTime;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setWarning($warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(OperationMetadataV1Alpha::class, 'Google_Service_Appengine_OperationMetadataV1Alpha');
