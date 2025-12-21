<?php


namespace Google\Service\SASPortalTesting;

class SasPortalDeployment extends \Google\Collection
{
  protected $collection_key = 'sasUserIds';
  
  public $displayName;
  
  public $frns;
  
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
  
  public function setFrns($frns)
  {
    $this->frns = $frns;
  }
  
  public function getFrns()
  {
    return $this->frns;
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


class_alias(SasPortalDeployment::class, 'Google_Service_SASPortalTesting_SasPortalDeployment');
