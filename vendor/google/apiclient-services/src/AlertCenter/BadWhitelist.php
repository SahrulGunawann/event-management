<?php


namespace Google\Service\AlertCenter;

class BadWhitelist extends \Google\Collection
{
  protected $collection_key = 'messages';
  protected $domainIdType = DomainId::class;
  protected $domainIdDataType = '';
  protected $maliciousEntityType = MaliciousEntity::class;
  protected $maliciousEntityDataType = '';
  protected $messagesType = GmailMessageInfo::class;
  protected $messagesDataType = 'array';
  
  public $sourceIp;

  
  public function setDomainId(DomainId $domainId)
  {
    $this->domainId = $domainId;
  }
  
  public function getDomainId()
  {
    return $this->domainId;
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
  
  public function setSourceIp($sourceIp)
  {
    $this->sourceIp = $sourceIp;
  }
  
  public function getSourceIp()
  {
    return $this->sourceIp;
  }
}


class_alias(BadWhitelist::class, 'Google_Service_AlertCenter_BadWhitelist');
