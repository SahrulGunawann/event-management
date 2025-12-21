<?php


namespace Google\Service\AlertCenter;

class PhishingSpike extends \Google\Collection
{
  protected $collection_key = 'messages';
  protected $domainIdType = DomainId::class;
  protected $domainIdDataType = '';
  
  public $isInternal;
  protected $maliciousEntityType = MaliciousEntity::class;
  protected $maliciousEntityDataType = '';
  protected $messagesType = GmailMessageInfo::class;
  protected $messagesDataType = 'array';

  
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
}


class_alias(PhishingSpike::class, 'Google_Service_AlertCenter_PhishingSpike');
