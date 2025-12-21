<?php


namespace Google\Service\AdExchangeBuyerII;

class PauseProposalDealsRequest extends \Google\Collection
{
  protected $collection_key = 'externalDealIds';
  
  public $externalDealIds;
  
  public $reason;

  
  public function setExternalDealIds($externalDealIds)
  {
    $this->externalDealIds = $externalDealIds;
  }
  
  public function getExternalDealIds()
  {
    return $this->externalDealIds;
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


class_alias(PauseProposalDealsRequest::class, 'Google_Service_AdExchangeBuyerII_PauseProposalDealsRequest');
