<?php


namespace Google\Service\CloudRun;

class StatusDetails extends \Google\Collection
{
  protected $collection_key = 'causes';
  protected $causesType = StatusCause::class;
  protected $causesDataType = 'array';
  
  public $group;
  
  public $kind;
  
  public $name;
  
  public $retryAfterSeconds;
  
  public $uid;

  
  public function setCauses($causes)
  {
    $this->causes = $causes;
  }
  
  public function getCauses()
  {
    return $this->causes;
  }
  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRetryAfterSeconds($retryAfterSeconds)
  {
    $this->retryAfterSeconds = $retryAfterSeconds;
  }
  
  public function getRetryAfterSeconds()
  {
    return $this->retryAfterSeconds;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(StatusDetails::class, 'Google_Service_CloudRun_StatusDetails');
