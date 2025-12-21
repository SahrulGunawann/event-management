<?php


namespace Google\Service\DataprocMetastore;

class Secret extends \Google\Model
{
  
  public $cloudSecret;

  
  public function setCloudSecret($cloudSecret)
  {
    $this->cloudSecret = $cloudSecret;
  }
  
  public function getCloudSecret()
  {
    return $this->cloudSecret;
  }
}


class_alias(Secret::class, 'Google_Service_DataprocMetastore_Secret');
