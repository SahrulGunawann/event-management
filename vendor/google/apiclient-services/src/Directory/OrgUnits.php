<?php


namespace Google\Service\Directory;

class OrgUnits extends \Google\Collection
{
  protected $collection_key = 'organizationUnits';
  
  public $etag;
  
  public $kind;
  protected $organizationUnitsType = OrgUnit::class;
  protected $organizationUnitsDataType = 'array';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOrganizationUnits($organizationUnits)
  {
    $this->organizationUnits = $organizationUnits;
  }
  
  public function getOrganizationUnits()
  {
    return $this->organizationUnits;
  }
}


class_alias(OrgUnits::class, 'Google_Service_Directory_OrgUnits');
