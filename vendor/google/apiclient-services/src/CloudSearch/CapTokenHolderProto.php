<?php


namespace Google\Service\CloudSearch;

class CapTokenHolderProto extends \Google\Model
{
  
  public $tokenHmacSha1Prefix;

  
  public function setTokenHmacSha1Prefix($tokenHmacSha1Prefix)
  {
    $this->tokenHmacSha1Prefix = $tokenHmacSha1Prefix;
  }
  
  public function getTokenHmacSha1Prefix()
  {
    return $this->tokenHmacSha1Prefix;
  }
}


class_alias(CapTokenHolderProto::class, 'Google_Service_CloudSearch_CapTokenHolderProto');
