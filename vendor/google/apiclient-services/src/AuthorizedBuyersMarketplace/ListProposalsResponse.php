<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class ListProposalsResponse extends \Google\Collection
{
  protected $collection_key = 'proposals';
  
  public $nextPageToken;
  protected $proposalsType = Proposal::class;
  protected $proposalsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProposals($proposals)
  {
    $this->proposals = $proposals;
  }
  
  public function getProposals()
  {
    return $this->proposals;
  }
}


class_alias(ListProposalsResponse::class, 'Google_Service_AuthorizedBuyersMarketplace_ListProposalsResponse');
