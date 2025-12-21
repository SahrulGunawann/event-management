<?php


namespace Google\Service\AdExchangeBuyer;

class GetOrdersResponse extends \Google\Collection
{
  protected $collection_key = 'proposals';
  protected $proposalsType = Proposal::class;
  protected $proposalsDataType = 'array';

  
  public function setProposals($proposals)
  {
    $this->proposals = $proposals;
  }
  
  public function getProposals()
  {
    return $this->proposals;
  }
}


class_alias(GetOrdersResponse::class, 'Google_Service_AdExchangeBuyer_GetOrdersResponse');
