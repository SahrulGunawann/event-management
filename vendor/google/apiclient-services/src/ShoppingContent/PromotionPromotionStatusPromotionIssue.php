<?php


namespace Google\Service\ShoppingContent;

class PromotionPromotionStatusPromotionIssue extends \Google\Model
{
  
  public $code;
  
  public $detail;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
  }
}


class_alias(PromotionPromotionStatusPromotionIssue::class, 'Google_Service_ShoppingContent_PromotionPromotionStatusPromotionIssue');
