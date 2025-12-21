<?php


namespace Google\Service\SASPortalTesting;

class SasPortalCustomer extends \Google\Collection
{
  protected $collection_key = 'sasUserIds';
  
  public $displayName;
  
  public $name;
  
  public $sasUserIds;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSasUserIds($sasUserIds)
  {
    $this->sasUserIds = $sasUserIds;
  }
  
  public function getSasUserIds()
  {
    return $this->sasUserIds;
  }
}


class_alias(SasPortalCustomer::class, 'Google_Service_SASPortalTesting_SasPortalCustomer');
