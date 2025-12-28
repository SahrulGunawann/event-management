<?php


namespace Google\Service\AdExchangeBuyer;

class UpdatePrivateAuctionProposalRequest extends \Google\Model
{
  public $externalDealId;
  protected $noteType = MarketplaceNote::class;
  protected $noteDataType = '';
  public $proposalRevisionNumber;
  public $updateAction;

  public function setExternalDealId($externalDealId)
  {
    $this->externalDealId = $externalDealId;
  }
  public function getExternalDealId()
  {
    return $this->externalDealId;
  }
  
  public function setNote(MarketplaceNote $note)
  {
    $this->note = $note;
  }
  
  public function getNote()
  {
    return $this->note;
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


class_alias(UpdatePrivateAuctionProposalRequest::class, 'Google_Service_AdExchangeBuyer_UpdatePrivateAuctionProposalRequest');
