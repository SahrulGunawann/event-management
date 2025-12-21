<?php


namespace Google\Service\Analytics;

class RemarketingAudience extends \Google\Collection
{
  protected $collection_key = 'linkedViews';
  
  public $accountId;
  protected $audienceDefinitionType = RemarketingAudienceAudienceDefinition::class;
  protected $audienceDefinitionDataType = '';
  
  public $audienceType;
  
  public $created;
  
  public $description;
  
  public $id;
  
  public $internalWebPropertyId;
  
  public $kind;
  protected $linkedAdAccountsType = LinkedForeignAccount::class;
  protected $linkedAdAccountsDataType = 'array';
  
  public $linkedViews;
  
  public $name;
  protected $stateBasedAudienceDefinitionType = RemarketingAudienceStateBasedAudienceDefinition::class;
  protected $stateBasedAudienceDefinitionDataType = '';
  
  public $updated;
  
  public $webPropertyId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAudienceDefinition(RemarketingAudienceAudienceDefinition $audienceDefinition)
  {
    $this->audienceDefinition = $audienceDefinition;
  }
  
  public function getAudienceDefinition()
  {
    return $this->audienceDefinition;
  }
  
  public function setAudienceType($audienceType)
  {
    $this->audienceType = $audienceType;
  }
  
  public function getAudienceType()
  {
    return $this->audienceType;
  }
  
  public function setCreated($created)
  {
    $this->created = $created;
  }
  
  public function getCreated()
  {
    return $this->created;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInternalWebPropertyId($internalWebPropertyId)
  {
    $this->internalWebPropertyId = $internalWebPropertyId;
  }
  
  public function getInternalWebPropertyId()
  {
    return $this->internalWebPropertyId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLinkedAdAccounts($linkedAdAccounts)
  {
    $this->linkedAdAccounts = $linkedAdAccounts;
  }
  
  public function getLinkedAdAccounts()
  {
    return $this->linkedAdAccounts;
  }
  
  public function setLinkedViews($linkedViews)
  {
    $this->linkedViews = $linkedViews;
  }
  
  public function getLinkedViews()
  {
    return $this->linkedViews;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStateBasedAudienceDefinition(RemarketingAudienceStateBasedAudienceDefinition $stateBasedAudienceDefinition)
  {
    $this->stateBasedAudienceDefinition = $stateBasedAudienceDefinition;
  }
  
  public function getStateBasedAudienceDefinition()
  {
    return $this->stateBasedAudienceDefinition;
  }
  
  public function setUpdated($updated)
  {
    $this->updated = $updated;
  }
  
  public function getUpdated()
  {
    return $this->updated;
  }
  
  public function setWebPropertyId($webPropertyId)
  {
    $this->webPropertyId = $webPropertyId;
  }
  
  public function getWebPropertyId()
  {
    return $this->webPropertyId;
  }
}


class_alias(RemarketingAudience::class, 'Google_Service_Analytics_RemarketingAudience');
