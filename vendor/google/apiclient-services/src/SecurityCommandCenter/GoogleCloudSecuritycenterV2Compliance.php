<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Compliance extends \Google\Collection
{
  protected $collection_key = 'ids';
  
  public $ids;
  
  public $standard;
  
  public $version;

  
  public function setIds($ids)
  {
    $this->ids = $ids;
  }
  
  public function getIds()
  {
    return $this->ids;
  }
  
  public function setStandard($standard)
  {
    $this->standard = $standard;
  }
  
  public function getStandard()
  {
    return $this->standard;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudSecuritycenterV2Compliance::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Compliance');
