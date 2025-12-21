<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSuspensionApprovalExpiration extends \Google\Model
{
  
  public $expireTime;
  
  public $liftWhenExpired;
  
  public $remindTime;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setLiftWhenExpired($liftWhenExpired)
  {
    $this->liftWhenExpired = $liftWhenExpired;
  }
  
  public function getLiftWhenExpired()
  {
    return $this->liftWhenExpired;
  }
  
  public function setRemindTime($remindTime)
  {
    $this->remindTime = $remindTime;
  }
  
  public function getRemindTime()
  {
    return $this->remindTime;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaSuspensionApprovalExpiration::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSuspensionApprovalExpiration');
