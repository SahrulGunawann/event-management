<?php


namespace Google\Service\AdExchangeBuyerII;

class Client extends \Google\Model
{
  
  public const ENTITY_TYPE_ENTITY_TYPE_UNSPECIFIED = 'ENTITY_TYPE_UNSPECIFIED';
  
  public const ENTITY_TYPE_ADVERTISER = 'ADVERTISER';
  
  public const ENTITY_TYPE_BRAND = 'BRAND';
  
  public const ENTITY_TYPE_AGENCY = 'AGENCY';
  
  public const ENTITY_TYPE_ENTITY_TYPE_UNCLASSIFIED = 'ENTITY_TYPE_UNCLASSIFIED';
  
  public const ROLE_CLIENT_ROLE_UNSPECIFIED = 'CLIENT_ROLE_UNSPECIFIED';
  
  public const ROLE_CLIENT_DEAL_VIEWER = 'CLIENT_DEAL_VIEWER';
  
  public const ROLE_CLIENT_DEAL_NEGOTIATOR = 'CLIENT_DEAL_NEGOTIATOR';
  
  public const ROLE_CLIENT_DEAL_APPROVER = 'CLIENT_DEAL_APPROVER';
  
  public const STATUS_CLIENT_STATUS_UNSPECIFIED = 'CLIENT_STATUS_UNSPECIFIED';
  
  public const STATUS_DISABLED = 'DISABLED';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public $clientAccountId;
  
  public $clientName;
  
  public $entityId;
  
  public $entityName;
  
  public $entityType;
  
  public $partnerClientId;
  
  public $role;
  
  public $status;
  
  public $visibleToSeller;

  
  public function setClientAccountId($clientAccountId)
  {
    $this->clientAccountId = $clientAccountId;
  }
  
  public function getClientAccountId()
  {
    return $this->clientAccountId;
  }
  
  public function setClientName($clientName)
  {
    $this->clientName = $clientName;
  }
  
  public function getClientName()
  {
    return $this->clientName;
  }
  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
  
  public function setEntityName($entityName)
  {
    $this->entityName = $entityName;
  }
  
  public function getEntityName()
  {
    return $this->entityName;
  }
  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setPartnerClientId($partnerClientId)
  {
    $this->partnerClientId = $partnerClientId;
  }
  
  public function getPartnerClientId()
  {
    return $this->partnerClientId;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setVisibleToSeller($visibleToSeller)
  {
    $this->visibleToSeller = $visibleToSeller;
  }
  
  public function getVisibleToSeller()
  {
    return $this->visibleToSeller;
  }
}


class_alias(Client::class, 'Google_Service_AdExchangeBuyerII_Client');
