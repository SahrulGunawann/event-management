<?php


namespace Google\Service\SASPortalTesting;

class SasPortalOrganization extends \Google\Model
{
  
  public $displayName;
  
  public $id;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(SasPortalOrganization::class, 'Google_Service_SASPortalTesting_SasPortalOrganization');
