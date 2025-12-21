<?php


namespace Google\Service\AdExchangeBuyer;

class CreateOrdersResponse extends \Google\Collection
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


class_alias(CreateOrdersResponse::class, 'Google_Service_AdExchangeBuyer_CreateOrdersResponse');
