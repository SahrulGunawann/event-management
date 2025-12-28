<?php


namespace Google\Service\Storage;

class BucketIpFilterPublicNetworkSource extends \Google\Collection
{
  protected $collection_key = 'allowedIpCidrRanges';
  
  public $allowedIpCidrRanges;

  
  public function setAllowedIpCidrRanges($allowedIpCidrRanges)
  {
    $this->allowedIpCidrRanges = $allowedIpCidrRanges;
  }
  
  public function getAllowedIpCidrRanges()
  {
    return $this->allowedIpCidrRanges;
  }
}


class_alias(BucketIpFilterPublicNetworkSource::class, 'Google_Service_Storage_BucketIpFilterPublicNetworkSource');
