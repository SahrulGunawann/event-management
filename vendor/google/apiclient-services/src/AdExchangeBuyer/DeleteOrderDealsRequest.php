<?php


namespace Google\Service\AdExchangeBuyer;

class DeleteOrderDealsRequest extends \Google\Collection
{
  protected $collection_key = 'dealIds';
  public $dealIds;
  public $proposalRevisionNumber;
  public $updateAction;

  public function setDealIds($dealIds)
  {
    $this->dealIds = $dealIds;
  }
  public function getDealIds()
  {
    return $this->dealIds;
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


class_alias(DeleteOrderDealsRequest::class, 'Google_Service_AdExchangeBuyer_DeleteOrderDealsRequest');
