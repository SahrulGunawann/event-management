<?php


namespace Google\Service\VMwareEngine;

class ListManagementDnsZoneBindingsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $managementDnsZoneBindingsType = ManagementDnsZoneBinding::class;
  protected $managementDnsZoneBindingsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setManagementDnsZoneBindings($managementDnsZoneBindings)
  {
    $this->managementDnsZoneBindings = $managementDnsZoneBindings;
  }
  
  public function getManagementDnsZoneBindings()
  {
    return $this->managementDnsZoneBindings;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListManagementDnsZoneBindingsResponse::class, 'Google_Service_VMwareEngine_ListManagementDnsZoneBindingsResponse');
