<?php


namespace Google\Service\BinaryAuthorization;

class TrustedDirectoryCheck extends \Google\Collection
{
  protected $collection_key = 'trustedDirPatterns';
  
  public $trustedDirPatterns;

  
  public function setTrustedDirPatterns($trustedDirPatterns)
  {
    $this->trustedDirPatterns = $trustedDirPatterns;
  }
  
  public function getTrustedDirPatterns()
  {
    return $this->trustedDirPatterns;
  }
}


class_alias(TrustedDirectoryCheck::class, 'Google_Service_BinaryAuthorization_TrustedDirectoryCheck');
