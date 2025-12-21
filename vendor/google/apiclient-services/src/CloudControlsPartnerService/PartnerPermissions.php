<?php


namespace Google\Service\CloudControlsPartnerService;

class PartnerPermissions extends \Google\Collection
{
  protected $collection_key = 'partnerPermissions';
  
  public $name;
  
  public $partnerPermissions;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartnerPermissions($partnerPermissions)
  {
    $this->partnerPermissions = $partnerPermissions;
  }
  
  public function getPartnerPermissions()
  {
    return $this->partnerPermissions;
  }
}


class_alias(PartnerPermissions::class, 'Google_Service_CloudControlsPartnerService_PartnerPermissions');
