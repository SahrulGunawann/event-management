<?php


namespace Google\Service\AlertCenter;

class MailPhishing extends \Google\Collection
{
  
  public const SYSTEM_ACTION_TYPE_SYSTEM_ACTION_TYPE_UNSPECIFIED = 'SYSTEM_ACTION_TYPE_UNSPECIFIED';
  
  public const SYSTEM_ACTION_TYPE_NO_OPERATION = 'NO_OPERATION';
  
  public const SYSTEM_ACTION_TYPE_REMOVED_FROM_INBOX = 'REMOVED_FROM_INBOX';
  protected $collection_key = 'messages';
  protected $domainIdType = DomainId::class;
  protected $domainIdDataType = '';
  
  public $isInternal;
  protected $maliciousEntityType = MaliciousEntity::class;
  protected $maliciousEntityDataType = '';
  protected $messagesType = GmailMessageInfo::class;
  protected $messagesDataType = 'array';
  
  public $systemActionType;

  
  public function setDomainId(DomainId $domainId)
  {
    $this->domainId = $domainId;
  }
  
  public function getDomainId()
  {
    return $this->domainId;
  }
  
  public function setIsInternal($isInternal)
  {
    $this->isInternal = $isInternal;
  }
  
  public function getIsInternal()
  {
    return $this->isInternal;
  }
  
  public function setMaliciousEntity(MaliciousEntity $maliciousEntity)
  {
    $this->maliciousEntity = $maliciousEntity;
  }
  
  public function getMaliciousEntity()
  {
    return $this->maliciousEntity;
  }
  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
  
  public function setSystemActionType($systemActionType)
  {
    $this->systemActionType = $systemActionType;
  }
  
  public function getSystemActionType()
  {
    return $this->systemActionType;
  }
}


class_alias(MailPhishing::class, 'Google_Service_AlertCenter_MailPhishing');
