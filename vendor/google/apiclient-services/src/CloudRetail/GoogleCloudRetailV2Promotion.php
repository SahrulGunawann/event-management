<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Promotion extends \Google\Model
{
  
  public $promotionId;

  
  public function setPromotionId($promotionId)
  {
    $this->promotionId = $promotionId;
  }
  
  public function getPromotionId()
  {
    return $this->promotionId;
  }
}


class_alias(GoogleCloudRetailV2Promotion::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Promotion');
