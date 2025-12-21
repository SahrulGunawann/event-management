<?php


namespace Google\Service\CloudTalentSolution;

class ListTenantsResponse extends \Google\Collection
{
  protected $collection_key = 'tenants';
  protected $metadataType = ResponseMetadata::class;
  protected $metadataDataType = '';
  
  public $nextPageToken;
  protected $tenantsType = Tenant::class;
  protected $tenantsDataType = 'array';

  
  public function setMetadata(ResponseMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTenants($tenants)
  {
    $this->tenants = $tenants;
  }
  
  public function getTenants()
  {
    return $this->tenants;
  }
}


class_alias(ListTenantsResponse::class, 'Google_Service_CloudTalentSolution_ListTenantsResponse');
