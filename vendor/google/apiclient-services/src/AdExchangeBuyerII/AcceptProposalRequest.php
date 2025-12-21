<?php


namespace Google\Service\AdExchangeBuyerII;

class AcceptProposalRequest extends \Google\Model
{
  
  public $proposalRevision;

  
  public function setProposalRevision($proposalRevision)
  {
    $this->proposalRevision = $proposalRevision;
  }
  
  public function getProposalRevision()
  {
    return $this->proposalRevision;
  }
}


class_alias(AcceptProposalRequest::class, 'Google_Service_AdExchangeBuyerII_AcceptProposalRequest');
