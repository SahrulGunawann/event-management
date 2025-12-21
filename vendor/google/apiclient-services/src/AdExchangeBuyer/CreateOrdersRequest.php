<?php


namespace Google\Service\AdExchangeBuyer;

class CreateOrdersRequest extends \Google\Collection
{
  protected $collection_key = 'proposals';
  protected $proposalsType = Proposal::class;
  protected $proposalsDataType = 'array';
  public $webPropertyCode;

  
  public function setProposals($proposals)
  {
    $this->proposals = $proposals;
  }
  
  public function getProposals()
  {
    return $this->proposals;
  }
  public function setWebPropertyCode($webPropertyCode)
  {
    $this->webPropertyCode = $webPropertyCode;
  }
  public function getWebPropertyCode()
  {
    return $this->webPropertyCode;
  }
}


class_alias(CreateOrdersRequest::class, 'Google_Service_AdExchangeBuyer_CreateOrdersRequest');
