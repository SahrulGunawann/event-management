<?php


namespace Google\Service\BigtableAdmin;

class DataBoostIsolationReadOnly extends \Google\Model
{
  
  public const COMPUTE_BILLING_OWNER_COMPUTE_BILLING_OWNER_UNSPECIFIED = 'COMPUTE_BILLING_OWNER_UNSPECIFIED';
  
  public const COMPUTE_BILLING_OWNER_HOST_PAYS = 'HOST_PAYS';
  
  public $computeBillingOwner;

  
  public function setComputeBillingOwner($computeBillingOwner)
  {
    $this->computeBillingOwner = $computeBillingOwner;
  }
  
  public function getComputeBillingOwner()
  {
    return $this->computeBillingOwner;
  }
}


class_alias(DataBoostIsolationReadOnly::class, 'Google_Service_BigtableAdmin_DataBoostIsolationReadOnly');
