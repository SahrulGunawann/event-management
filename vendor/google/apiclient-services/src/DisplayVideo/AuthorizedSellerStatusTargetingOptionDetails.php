<?php


namespace Google\Service\DisplayVideo;

class AuthorizedSellerStatusTargetingOptionDetails extends \Google\Model
{
  
  public const AUTHORIZED_SELLER_STATUS_AUTHORIZED_SELLER_STATUS_UNSPECIFIED = 'AUTHORIZED_SELLER_STATUS_UNSPECIFIED';
  
  public const AUTHORIZED_SELLER_STATUS_AUTHORIZED_SELLER_STATUS_AUTHORIZED_DIRECT_SELLERS_ONLY = 'AUTHORIZED_SELLER_STATUS_AUTHORIZED_DIRECT_SELLERS_ONLY';
  
  public const AUTHORIZED_SELLER_STATUS_AUTHORIZED_SELLER_STATUS_AUTHORIZED_AND_NON_PARTICIPATING_PUBLISHERS = 'AUTHORIZED_SELLER_STATUS_AUTHORIZED_AND_NON_PARTICIPATING_PUBLISHERS';
  
  public $authorizedSellerStatus;

  
  public function setAuthorizedSellerStatus($authorizedSellerStatus)
  {
    $this->authorizedSellerStatus = $authorizedSellerStatus;
  }
  
  public function getAuthorizedSellerStatus()
  {
    return $this->authorizedSellerStatus;
  }
}


class_alias(AuthorizedSellerStatusTargetingOptionDetails::class, 'Google_Service_DisplayVideo_AuthorizedSellerStatusTargetingOptionDetails');
