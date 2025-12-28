<?php


namespace Google\Service\ShoppingContent;

class ReturnPolicyOnlinePolicy extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_NUMBER_OF_DAYS_AFTER_DELIVERY = 'NUMBER_OF_DAYS_AFTER_DELIVERY';
  
  public const TYPE_NO_RETURNS = 'NO_RETURNS';
  
  public const TYPE_LIFETIME_RETURNS = 'LIFETIME_RETURNS';
  
  public $days;
  
  public $type;

  
  public function setDays($days)
  {
    $this->days = $days;
  }
  
  public function getDays()
  {
    return $this->days;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ReturnPolicyOnlinePolicy::class, 'Google_Service_ShoppingContent_ReturnPolicyOnlinePolicy');
