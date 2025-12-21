<?php


namespace Google\Service\ShoppingContent;

class ShoppingAdsProgramStatusReviewIneligibilityReasonDetails extends \Google\Model
{
  
  public $cooldownTime;

  
  public function setCooldownTime($cooldownTime)
  {
    $this->cooldownTime = $cooldownTime;
  }
  
  public function getCooldownTime()
  {
    return $this->cooldownTime;
  }
}


class_alias(ShoppingAdsProgramStatusReviewIneligibilityReasonDetails::class, 'Google_Service_ShoppingContent_ShoppingAdsProgramStatusReviewIneligibilityReasonDetails');
