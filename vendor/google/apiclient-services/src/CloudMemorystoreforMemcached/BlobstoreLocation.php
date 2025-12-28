<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class BlobstoreLocation extends \Google\Collection
{
  protected $collection_key = 'policyId';
  
  public $policyId;

  
  public function setPolicyId($policyId)
  {
    $this->policyId = $policyId;
  }
  
  public function getPolicyId()
  {
    return $this->policyId;
  }
}


class_alias(BlobstoreLocation::class, 'Google_Service_CloudMemorystoreforMemcached_BlobstoreLocation');
