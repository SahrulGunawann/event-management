<?php


namespace Google\Service\Compute;

class BackendServiceUsedBy extends \Google\Model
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


class_alias(BackendServiceUsedBy::class, 'Google_Service_Compute_BackendServiceUsedBy');
