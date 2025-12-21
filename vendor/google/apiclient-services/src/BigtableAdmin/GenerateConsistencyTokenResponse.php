<?php


namespace Google\Service\BigtableAdmin;

class GenerateConsistencyTokenResponse extends \Google\Model
{
  
  public $consistencyToken;

  
  public function setConsistencyToken($consistencyToken)
  {
    $this->consistencyToken = $consistencyToken;
  }
  
  public function getConsistencyToken()
  {
    return $this->consistencyToken;
  }
}


class_alias(GenerateConsistencyTokenResponse::class, 'Google_Service_BigtableAdmin_GenerateConsistencyTokenResponse');
