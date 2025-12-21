<?php


namespace Google\Service\AdExchangeBuyerII;

class Proposal extends \Google\Collection
{
  
  public const LAST_UPDATER_OR_COMMENTOR_ROLE_BUYER_SELLER_ROLE_UNSPECIFIED = 'BUYER_SELLER_ROLE_UNSPECIFIED';
  
  public const LAST_UPDATER_OR_COMMENTOR_ROLE_BUYER = 'BUYER';
  
  public const LAST_UPDATER_OR_COMMENTOR_ROLE_SELLER = 'SELLER';
  
  public const ORIGINATOR_ROLE_BUYER_SELLER_ROLE_UNSPECIFIED = 'BUYER_SELLER_ROLE_UNSPECIFIED';
  
  public const ORIGINATOR_ROLE_BUYER = 'BUYER';
  
  public const ORIGINATOR_ROLE_SELLER = 'SELLER';
  
  public const PROPOSAL_STATE_PROPOSAL_STATE_UNSPECIFIED = 'PROPOSAL_STATE_UNSPECIFIED';
  
  public const PROPOSAL_STATE_PROPOSED = 'PROPOSED';
  
  public const PROPOSAL_STATE_BUYER_ACCEPTED = 'BUYER_ACCEPTED';
  
  public const PROPOSAL_STATE_SELLER_ACCEPTED = 'SELLER_ACCEPTED';
  
  public const PROPOSAL_STATE_CANCELED = 'CANCELED';
  
  public const PROPOSAL_STATE_FINALIZED = 'FINALIZED';
  protected $collection_key = 'sellerContacts';
  protected $billedBuyerType = Buyer::class;
  protected $billedBuyerDataType = '';
  protected $buyerType = Buyer::class;
  protected $buyerDataType = '';
  protected $buyerContactsType = ContactInformation::class;
  protected $buyerContactsDataType = 'array';
  protected $buyerPrivateDataType = PrivateData::class;
  protected $buyerPrivateDataDataType = '';
  protected $dealsType = Deal::class;
  protected $dealsDataType = 'array';
  
  public $displayName;
  
  public $isRenegotiating;
  
  public $isSetupComplete;
  
  public $lastUpdaterOrCommentorRole;
  protected $notesType = Note::class;
  protected $notesDataType = 'array';
  
  public $originatorRole;
  
  public $privateAuctionId;
  
  public $proposalId;
  
  public $proposalRevision;
  
  public $proposalState;
  protected $sellerType = Seller::class;
  protected $sellerDataType = '';
  protected $sellerContactsType = ContactInformation::class;
  protected $sellerContactsDataType = 'array';
  
  public $termsAndConditions;
  
  public $updateTime;

  
  public function setBilledBuyer(Buyer $billedBuyer)
  {
    $this->billedBuyer = $billedBuyer;
  }
  
  public function getBilledBuyer()
  {
    return $this->billedBuyer;
  }
  
  public function setBuyer(Buyer $buyer)
  {
    $this->buyer = $buyer;
  }
  
  public function getBuyer()
  {
    return $this->buyer;
  }
  
  public function setBuyerContacts($buyerContacts)
  {
    $this->buyerContacts = $buyerContacts;
  }
  
  public function getBuyerContacts()
  {
    return $this->buyerContacts;
  }
  
  public function setBuyerPrivateData(PrivateData $buyerPrivateData)
  {
    $this->buyerPrivateData = $buyerPrivateData;
  }
  
  public function getBuyerPrivateData()
  {
    return $this->buyerPrivateData;
  }
  
  public function setDeals($deals)
  {
    $this->deals = $deals;
  }
  
  public function getDeals()
  {
    return $this->deals;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIsRenegotiating($isRenegotiating)
  {
    $this->isRenegotiating = $isRenegotiating;
  }
  
  public function getIsRenegotiating()
  {
    return $this->isRenegotiating;
  }
  
  public function setIsSetupComplete($isSetupComplete)
  {
    $this->isSetupComplete = $isSetupComplete;
  }
  
  public function getIsSetupComplete()
  {
    return $this->isSetupComplete;
  }
  
  public function setLastUpdaterOrCommentorRole($lastUpdaterOrCommentorRole)
  {
    $this->lastUpdaterOrCommentorRole = $lastUpdaterOrCommentorRole;
  }
  
  public function getLastUpdaterOrCommentorRole()
  {
    return $this->lastUpdaterOrCommentorRole;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
  
  public function setOriginatorRole($originatorRole)
  {
    $this->originatorRole = $originatorRole;
  }
  
  public function getOriginatorRole()
  {
    return $this->originatorRole;
  }
  
  public function setPrivateAuctionId($privateAuctionId)
  {
    $this->privateAuctionId = $privateAuctionId;
  }
  
  public function getPrivateAuctionId()
  {
    return $this->privateAuctionId;
  }
  
  public function setProposalId($proposalId)
  {
    $this->proposalId = $proposalId;
  }
  
  public function getProposalId()
  {
    return $this->proposalId;
  }
  
  public function setProposalRevision($proposalRevision)
  {
    $this->proposalRevision = $proposalRevision;
  }
  
  public function getProposalRevision()
  {
    return $this->proposalRevision;
  }
  
  public function setProposalState($proposalState)
  {
    $this->proposalState = $proposalState;
  }
  
  public function getProposalState()
  {
    return $this->proposalState;
  }
  
  public function setSeller(Seller $seller)
  {
    $this->seller = $seller;
  }
  
  public function getSeller()
  {
    return $this->seller;
  }
  
  public function setSellerContacts($sellerContacts)
  {
    $this->sellerContacts = $sellerContacts;
  }
  
  public function getSellerContacts()
  {
    return $this->sellerContacts;
  }
  
  public function setTermsAndConditions($termsAndConditions)
  {
    $this->termsAndConditions = $termsAndConditions;
  }
  
  public function getTermsAndConditions()
  {
    return $this->termsAndConditions;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Proposal::class, 'Google_Service_AdExchangeBuyerII_Proposal');
