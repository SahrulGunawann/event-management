<?php


namespace Google\Service\ShoppingContent;

class LinkedAccount extends \Google\Collection
{
  protected $collection_key = 'services';
  
  public $linkedAccountId;
  protected $servicesType = LinkService::class;
  protected $servicesDataType = 'array';

  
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


class_alias(LinkedAccount::class, 'Google_Service_ShoppingContent_LinkedAccount');
