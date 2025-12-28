<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueFinding extends \Google\Model
{
  protected $cveType = GoogleCloudSecuritycenterV2IssueFindingCve::class;
  protected $cveDataType = '';
  
  public $name;
  protected $securityBulletinType = GoogleCloudSecuritycenterV2IssueFindingSecurityBulletin::class;
  protected $securityBulletinDataType = '';

  
  public function setCve(GoogleCloudSecuritycenterV2IssueFindingCve $cve)
  {
    $this->cve = $cve;
  }
  
  public function getCve()
  {
    return $this->cve;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecurityBulletin(GoogleCloudSecuritycenterV2IssueFindingSecurityBulletin $securityBulletin)
  {
    $this->securityBulletin = $securityBulletin;
  }
  
  public function getSecurityBulletin()
  {
    return $this->securityBulletin;
  }
}


class_alias(GoogleCloudSecuritycenterV2IssueFinding::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueFinding');
