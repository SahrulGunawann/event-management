<?php


namespace Google\Service\ShoppingContent;

class RequestReviewFreeListingsRequest extends \Google\Model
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


class_alias(RequestReviewFreeListingsRequest::class, 'Google_Service_ShoppingContent_RequestReviewFreeListingsRequest');
