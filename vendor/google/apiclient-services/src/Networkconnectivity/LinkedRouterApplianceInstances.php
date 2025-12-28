<?php


namespace Google\Service\Networkconnectivity;

class LinkedRouterApplianceInstances extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $includeImportRanges;
  protected $instancesType = RouterApplianceInstance::class;
  protected $instancesDataType = 'array';
  
  public $siteToSiteDataTransfer;
  
  public $vpcNetwork;

  
  public function setIncludeImportRanges($includeImportRanges)
  {
    $this->includeImportRanges = $includeImportRanges;
  }
  
  public function getIncludeImportRanges()
  {
    return $this->includeImportRanges;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setSiteToSiteDataTransfer($siteToSiteDataTransfer)
  {
    $this->siteToSiteDataTransfer = $siteToSiteDataTransfer;
  }
  
  public function getSiteToSiteDataTransfer()
  {
    return $this->siteToSiteDataTransfer;
  }
  
  public function setVpcNetwork($vpcNetwork)
  {
    $this->vpcNetwork = $vpcNetwork;
  }
  
  public function getVpcNetwork()
  {
    return $this->vpcNetwork;
  }
}


class_alias(LinkedRouterApplianceInstances::class, 'Google_Service_Networkconnectivity_LinkedRouterApplianceInstances');
