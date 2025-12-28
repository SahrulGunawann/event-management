<?php


namespace Google\Service\AndroidProvisioningPartner;

class ListVendorsResponse extends \Google\Collection
{
  protected $collection_key = 'vendors';
  
  public $nextPageToken;
  
  public $totalSize;
  protected $vendorsType = Company::class;
  protected $vendorsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
  
  public function setVendors($vendors)
  {
    $this->vendors = $vendors;
  }
  
  public function getVendors()
  {
    return $this->vendors;
  }
}


class_alias(ListVendorsResponse::class, 'Google_Service_AndroidProvisioningPartner_ListVendorsResponse');
