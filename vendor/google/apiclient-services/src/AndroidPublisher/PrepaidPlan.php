<?php


namespace Google\Service\AndroidPublisher;

class PrepaidPlan extends \Google\Model
{
  
  public $allowExtendAfterTime;

  
  public function setAllowExtendAfterTime($allowExtendAfterTime)
  {
    $this->allowExtendAfterTime = $allowExtendAfterTime;
  }
  
  public function getAllowExtendAfterTime()
  {
    return $this->allowExtendAfterTime;
  }
}


class_alias(PrepaidPlan::class, 'Google_Service_AndroidPublisher_PrepaidPlan');
