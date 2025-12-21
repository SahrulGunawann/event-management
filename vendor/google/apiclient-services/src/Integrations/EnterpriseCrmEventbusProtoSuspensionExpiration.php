<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoSuspensionExpiration extends \Google\Model
{
  
  public $expireAfterMs;
  
  public $liftWhenExpired;
  
  public $remindAfterMs;

  
  public function setExpireAfterMs($expireAfterMs)
  {
    $this->expireAfterMs = $expireAfterMs;
  }
  
  public function getExpireAfterMs()
  {
    return $this->expireAfterMs;
  }
  
  public function setLiftWhenExpired($liftWhenExpired)
  {
    $this->liftWhenExpired = $liftWhenExpired;
  }
  
  public function getLiftWhenExpired()
  {
    return $this->liftWhenExpired;
  }
  
  public function setRemindAfterMs($remindAfterMs)
  {
    $this->remindAfterMs = $remindAfterMs;
  }
  
  public function getRemindAfterMs()
  {
    return $this->remindAfterMs;
  }
}


class_alias(EnterpriseCrmEventbusProtoSuspensionExpiration::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoSuspensionExpiration');
