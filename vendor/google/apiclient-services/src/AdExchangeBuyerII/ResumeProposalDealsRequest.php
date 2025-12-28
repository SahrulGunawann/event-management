<?php


namespace Google\Service\AdExchangeBuyerII;

class ResumeProposalDealsRequest extends \Google\Collection
{
  protected $collection_key = 'externalDealIds';
  
  public $externalDealIds;

  
  public function setExternalDealIds($externalDealIds)
  {
    $this->externalDealIds = $externalDealIds;
  }
  
  public function getExternalDealIds()
  {
    return $this->externalDealIds;
  }
}


class_alias(ResumeProposalDealsRequest::class, 'Google_Service_AdExchangeBuyerII_ResumeProposalDealsRequest');
