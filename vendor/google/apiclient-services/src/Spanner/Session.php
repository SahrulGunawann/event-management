<?php


namespace Google\Service\Spanner;

class Session extends \Google\Model
{
  
  public $approximateLastUseTime;
  
  public $createTime;
  
  public $creatorRole;
  
  public $labels;
  
  public $multiplexed;
  
  public $name;

  
  public function setApproximateLastUseTime($approximateLastUseTime)
  {
    $this->approximateLastUseTime = $approximateLastUseTime;
  }
  
  public function getApproximateLastUseTime()
  {
    return $this->approximateLastUseTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatorRole($creatorRole)
  {
    $this->creatorRole = $creatorRole;
  }
  
  public function getCreatorRole()
  {
    return $this->creatorRole;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMultiplexed($multiplexed)
  {
    $this->multiplexed = $multiplexed;
  }
  
  public function getMultiplexed()
  {
    return $this->multiplexed;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Session::class, 'Google_Service_Spanner_Session');
