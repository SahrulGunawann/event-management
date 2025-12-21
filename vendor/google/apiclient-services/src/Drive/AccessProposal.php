<?php


namespace Google\Service\Drive;

class AccessProposal extends \Google\Collection
{
  protected $collection_key = 'rolesAndViews';
  
  public $createTime;
  
  public $fileId;
  
  public $proposalId;
  
  public $recipientEmailAddress;
  
  public $requestMessage;
  
  public $requesterEmailAddress;
  protected $rolesAndViewsType = AccessProposalRoleAndView::class;
  protected $rolesAndViewsDataType = 'array';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFileId($fileId)
  {
    $this->fileId = $fileId;
  }
  
  public function getFileId()
  {
    return $this->fileId;
  }
  
  public function setProposalId($proposalId)
  {
    $this->proposalId = $proposalId;
  }
  
  public function getProposalId()
  {
    return $this->proposalId;
  }
  
  public function setRecipientEmailAddress($recipientEmailAddress)
  {
    $this->recipientEmailAddress = $recipientEmailAddress;
  }
  
  public function getRecipientEmailAddress()
  {
    return $this->recipientEmailAddress;
  }
  
  public function setRequestMessage($requestMessage)
  {
    $this->requestMessage = $requestMessage;
  }
  
  public function getRequestMessage()
  {
    return $this->requestMessage;
  }
  
  public function setRequesterEmailAddress($requesterEmailAddress)
  {
    $this->requesterEmailAddress = $requesterEmailAddress;
  }
  
  public function getRequesterEmailAddress()
  {
    return $this->requesterEmailAddress;
  }
  
  public function setRolesAndViews($rolesAndViews)
  {
    $this->rolesAndViews = $rolesAndViews;
  }
  
  public function getRolesAndViews()
  {
    return $this->rolesAndViews;
  }
}


class_alias(AccessProposal::class, 'Google_Service_Drive_AccessProposal');
