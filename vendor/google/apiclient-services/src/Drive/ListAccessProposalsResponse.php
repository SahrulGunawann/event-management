<?php


namespace Google\Service\Drive;

class ListAccessProposalsResponse extends \Google\Collection
{
  protected $collection_key = 'accessProposals';
  protected $accessProposalsType = AccessProposal::class;
  protected $accessProposalsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAccessProposals($accessProposals)
  {
    $this->accessProposals = $accessProposals;
  }
  
  public function getAccessProposals()
  {
    return $this->accessProposals;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListAccessProposalsResponse::class, 'Google_Service_Drive_ListAccessProposalsResponse');
