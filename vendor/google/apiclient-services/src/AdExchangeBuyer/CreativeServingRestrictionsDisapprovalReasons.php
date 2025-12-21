<?php


namespace Google\Service\AdExchangeBuyer;

class CreativeServingRestrictionsDisapprovalReasons extends \Google\Collection
{
  protected $collection_key = 'details';
  public $details;
  public $reason;

  public function setDetails($details)
  {
    $this->details = $details;
  }
  public function getDetails()
  {
    return $this->details;
  }
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(CreativeServingRestrictionsDisapprovalReasons::class, 'Google_Service_AdExchangeBuyer_CreativeServingRestrictionsDisapprovalReasons');
