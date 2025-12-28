<?php


namespace Google\Service\AndroidPublisher;

class VanityCode extends \Google\Model
{
  
  public $promotionCode;

  
  public function setPromotionCode($promotionCode)
  {
    $this->promotionCode = $promotionCode;
  }
  
  public function getPromotionCode()
  {
    return $this->promotionCode;
  }
}


class_alias(VanityCode::class, 'Google_Service_AndroidPublisher_VanityCode');
