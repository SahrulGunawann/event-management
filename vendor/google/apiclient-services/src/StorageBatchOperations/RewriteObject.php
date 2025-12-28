<?php


namespace Google\Service\StorageBatchOperations;

class RewriteObject extends \Google\Model
{
  
  public $kmsKey;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
}


class_alias(RewriteObject::class, 'Google_Service_StorageBatchOperations_RewriteObject');
