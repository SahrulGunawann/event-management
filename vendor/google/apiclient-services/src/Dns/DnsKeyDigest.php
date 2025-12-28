<?php


namespace Google\Service\Dns;

class DnsKeyDigest extends \Google\Model
{
  public const TYPE_sha1 = 'sha1';
  public const TYPE_sha256 = 'sha256';
  public const TYPE_sha384 = 'sha384';
  
  public $digest;
  
  public $type;

  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(DnsKeyDigest::class, 'Google_Service_Dns_DnsKeyDigest');
