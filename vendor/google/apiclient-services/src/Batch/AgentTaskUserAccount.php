<?php


namespace Google\Service\Batch;

class AgentTaskUserAccount extends \Google\Model
{
  
  public $gid;
  
  public $uid;

  
  public function setGid($gid)
  {
    $this->gid = $gid;
  }
  
  public function getGid()
  {
    return $this->gid;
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


class_alias(AgentTaskUserAccount::class, 'Google_Service_Batch_AgentTaskUserAccount');
