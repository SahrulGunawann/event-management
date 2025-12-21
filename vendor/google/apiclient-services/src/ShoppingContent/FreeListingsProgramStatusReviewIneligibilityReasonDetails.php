<?php


namespace Google\Service\ShoppingContent;

class FreeListingsProgramStatusReviewIneligibilityReasonDetails extends \Google\Model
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


class_alias(FreeListingsProgramStatusReviewIneligibilityReasonDetails::class, 'Google_Service_ShoppingContent_FreeListingsProgramStatusReviewIneligibilityReasonDetails');
