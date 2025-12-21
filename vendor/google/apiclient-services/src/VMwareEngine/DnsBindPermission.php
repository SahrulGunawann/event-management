<?php


namespace Google\Service\VMwareEngine;

class DnsBindPermission extends \Google\Collection
{
  protected $collection_key = 'principals';
  
  public $name;
  protected $principalsType = Principal::class;
  protected $principalsDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrincipals($principals)
  {
    $this->principals = $principals;
  }
  
  public function getPrincipals()
  {
    return $this->principals;
  }
}


class_alias(DnsBindPermission::class, 'Google_Service_VMwareEngine_DnsBindPermission');
