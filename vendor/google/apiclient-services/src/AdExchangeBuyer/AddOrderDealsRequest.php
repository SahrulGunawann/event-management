<?php


namespace Google\Service\AdExchangeBuyer;

class AddOrderDealsRequest extends \Google\Collection
{
  protected $collection_key = 'deals';
  protected $dealsType = MarketplaceDeal::class;
  protected $dealsDataType = 'array';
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


class_alias(AddOrderDealsRequest::class, 'Google_Service_AdExchangeBuyer_AddOrderDealsRequest');
