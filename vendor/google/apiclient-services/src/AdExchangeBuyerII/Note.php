<?php


namespace Google\Service\AdExchangeBuyerII;

class Note extends \Google\Model
{
  
  public const CREATOR_ROLE_BUYER_SELLER_ROLE_UNSPECIFIED = 'BUYER_SELLER_ROLE_UNSPECIFIED';
  
  public const CREATOR_ROLE_BUYER = 'BUYER';
  
  public const CREATOR_ROLE_SELLER = 'SELLER';
  
  public $createTime;
  
  public $creatorRole;
  
  public $note;
  
  public $noteId;
  
  public $proposalRevision;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatorRole($creatorRole)
  {
    $this->creatorRole = $creatorRole;
  }
  
  public function getCreatorRole()
  {
    return $this->creatorRole;
  }
  
  public function setNote($note)
  {
    $this->note = $note;
  }
  
  public function getNote()
  {
    return $this->note;
  }
  
  public function setNoteId($noteId)
  {
    $this->noteId = $noteId;
  }
  
  public function getNoteId()
  {
    return $this->noteId;
  }
  
  public function setProposalRevision($proposalRevision)
  {
    $this->proposalRevision = $proposalRevision;
  }
  
  public function getProposalRevision()
  {
    return $this->proposalRevision;
  }
}


class_alias(Note::class, 'Google_Service_AdExchangeBuyerII_Note');
