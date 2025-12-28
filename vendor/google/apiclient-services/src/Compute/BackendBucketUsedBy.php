<?php


namespace Google\Service\Compute;

class BackendBucketUsedBy extends \Google\Model
{
  
  public $reference;

  
  public function setReference($reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
}


class_alias(BackendBucketUsedBy::class, 'Google_Service_Compute_BackendBucketUsedBy');
