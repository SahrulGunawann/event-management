<?php


namespace Google\Service\Eventarc;

class ChannelConnection extends \Google\Model
{
  
  public $activationToken;
  
  public $channel;
  
  public $createTime;
  
  public $labels;
  
  public $name;
  
  public $uid;
  
  public $updateTime;

  
  public function setActivationToken($activationToken)
  {
    $this->activationToken = $activationToken;
  }
  
  public function getActivationToken()
  {
    return $this->activationToken;
  }
  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(ChannelConnection::class, 'Google_Service_Eventarc_ChannelConnection');
