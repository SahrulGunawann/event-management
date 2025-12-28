<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class PauseFinalizedDealRequest extends \Google\Model
{
  
  public $reason;

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(PauseFinalizedDealRequest::class, 'Google_Service_AuthorizedBuyersMarketplace_PauseFinalizedDealRequest');
