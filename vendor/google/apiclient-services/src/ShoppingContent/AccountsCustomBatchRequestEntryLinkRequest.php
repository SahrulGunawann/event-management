<?php


namespace Google\Service\ShoppingContent;

class AccountsCustomBatchRequestEntryLinkRequest extends \Google\Collection
{
  protected $collection_key = 'services';
  
  public $action;
  
  public $linkType;
  
  public $linkedAccountId;
  
  public $services;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setLinkType($linkType)
  {
    $this->linkType = $linkType;
  }
  
  public function getLinkType()
  {
    return $this->linkType;
  }
  
  public function setLinkedAccountId($linkedAccountId)
  {
    $this->linkedAccountId = $linkedAccountId;
  }
  
  public function getLinkedAccountId()
  {
    return $this->linkedAccountId;
  }
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(AccountsCustomBatchRequestEntryLinkRequest::class, 'Google_Service_ShoppingContent_AccountsCustomBatchRequestEntryLinkRequest');
