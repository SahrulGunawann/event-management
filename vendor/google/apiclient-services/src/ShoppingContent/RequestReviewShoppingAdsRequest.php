<?php


namespace Google\Service\ShoppingContent;

class RequestReviewShoppingAdsRequest extends \Google\Model
{
  
  public $regionCode;

  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(RequestReviewShoppingAdsRequest::class, 'Google_Service_ShoppingContent_RequestReviewShoppingAdsRequest');
