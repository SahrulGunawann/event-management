<?php


namespace Google\Service\AdExchangeBuyer;

class EditAllOrderDealsRequest extends \Google\Collection
{
  protected $collection_key = 'deals';
  protected $dealsType = MarketplaceDeal::class;
  protected $dealsDataType = 'array';
  protected $proposalType = Proposal::class;
  protected $proposalDataType = '';
  public $proposalRevisionNumber;
  public $updateAction;

  
  public function setDeals($deals)
  {
    $this->deals = $deals;
  }
  
  public function getDeals()
  {
    return $this->deals;
  }
  
  public function setProposal(Proposal $proposal)
  {
    $this->proposal = $proposal;
  }
  
  public function getProposal()
  {
    return $this->proposal;
  }
  public function setProposalRevisionNumber($proposalRevisionNumber)
  {
    $this->proposalRevisionNumber = $proposalRevisionNumber;
  }
  public function getProposalRevisionNumber()
  {
    return $this->proposalRevisionNumber;
  }
  public function setUpdateAction($updateAction)
  {
    $this->updateAction = $updateAction;
  }
  public function getUpdateAction()
  {
    return $this->updateAction;
  }
}


class_alias(EditAllOrderDealsRequest::class, 'Google_Service_AdExchangeBuyer_EditAllOrderDealsRequest');
