<?php


namespace Google\Service\AnalyticsHub;

class RevokeSubscriptionRequest extends \Google\Model
{
  
  public $revokeCommercial;

  
  public function setRevokeCommercial($revokeCommercial)
  {
    $this->revokeCommercial = $revokeCommercial;
  }
  
  public function getRevokeCommercial()
  {
    return $this->revokeCommercial;
  }
}


class_alias(RevokeSubscriptionRequest::class, 'Google_Service_AnalyticsHub_RevokeSubscriptionRequest');
