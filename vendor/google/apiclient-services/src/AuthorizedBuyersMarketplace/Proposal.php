<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class Proposal extends \Google\Collection
{
  
  public const DEAL_TYPE_DEAL_TYPE_UNSPECIFIED = 'DEAL_TYPE_UNSPECIFIED';
  
  public const DEAL_TYPE_PREFERRED_DEAL = 'PREFERRED_DEAL';
  
  public const DEAL_TYPE_PRIVATE_AUCTION = 'PRIVATE_AUCTION';
  
  public const DEAL_TYPE_PROGRAMMATIC_GUARANTEED = 'PROGRAMMATIC_GUARANTEED';
  
  public const LAST_UPDATER_OR_COMMENTOR_ROLE_BUYER_SELLER_ROLE_UNSPECIFIED = 'BUYER_SELLER_ROLE_UNSPECIFIED';
  
  public const LAST_UPDATER_OR_COMMENTOR_ROLE_BUYER = 'BUYER';
  
  public const LAST_UPDATER_OR_COMMENTOR_ROLE_SELLER = 'SELLER';
  
  public const ORIGINATOR_ROLE_BUYER_SELLER_ROLE_UNSPECIFIED = 'BUYER_SELLER_ROLE_UNSPECIFIED';
  
  public const ORIGINATOR_ROLE_BUYER = 'BUYER';
  
  public const ORIGINATOR_ROLE_SELLER = 'SELLER';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_BUYER_REVIEW_REQUESTED = 'BUYER_REVIEW_REQUESTED';
  
  public const STATE_SELLER_REVIEW_REQUESTED = 'SELLER_REVIEW_REQUESTED';
  
  public const STATE_BUYER_ACCEPTANCE_REQUESTED = 'BUYER_ACCEPTANCE_REQUESTED';
  
  public const STATE_FINALIZED = 'FINALIZED';
  
  public const STATE_TERMINATED = 'TERMINATED';
  protected $collection_key = 'sellerContacts';
  
  public $billedBuyer;
  
  public $buyer;
  protected $buyerContactsType = Contact::class;
  protected $buyerContactsDataType = 'array';
  protected $buyerPrivateDataType = PrivateData::class;
  protected $buyerPrivateDataDataType = '';
  
  public $client;
  
  public $dealType;
  
  public $displayName;
  
  public $isRenegotiating;
  
  public $lastUpdaterOrCommentorRole;
  
  public $name;
  protected $notesType = Note::class;
  protected $notesDataType = 'array';
  
  public $originatorRole;
  
  public $pausingConsented;
  
  public $proposalRevision;
  
  public $publisherProfile;
  protected $sellerContactsType = Contact::class;
  protected $sellerContactsDataType = 'array';
  
  public $state;
  
  public $termsAndConditions;
  
  public $updateTime;

  
  public function setBilledBuyer($billedBuyer)
  {
    $this->billedBuyer = $billedBuyer;
  }
  
  public function getBilledBuyer()
  {
    return $this->billedBuyer;
  }
  
  public function setBuyer($buyer)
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
  
  public function setClient($client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setDealType($dealType)
  {
    $this->dealType = $dealType;
  }
  
  public function getDealType()
  {
    return $this->dealType;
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
  
  public function setLastUpdaterOrCommentorRole($lastUpdaterOrCommentorRole)
  {
    $this->lastUpdaterOrCommentorRole = $lastUpdaterOrCommentorRole;
  }
  
  public function getLastUpdaterOrCommentorRole()
  {
    return $this->lastUpdaterOrCommentorRole;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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
  
  public function setPausingConsented($pausingConsented)
  {
    $this->pausingConsented = $pausingConsented;
  }
  
  public function getPausingConsented()
  {
    return $this->pausingConsented;
  }
  
  public function setProposalRevision($proposalRevision)
  {
    $this->proposalRevision = $proposalRevision;
  }
  
  public function getProposalRevision()
  {
    return $this->proposalRevision;
  }
  
  public function setPublisherProfile($publisherProfile)
  {
    $this->publisherProfile = $publisherProfile;
  }
  
  public function getPublisherProfile()
  {
    return $this->publisherProfile;
  }
  
  public function setSellerContacts($sellerContacts)
  {
    $this->sellerContacts = $sellerContacts;
  }
  
  public function getSellerContacts()
  {
    return $this->sellerContacts;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(Proposal::class, 'Google_Service_AuthorizedBuyersMarketplace_Proposal');
