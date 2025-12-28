<?php


namespace Google\Service\CloudDomains;

class DsRecord extends \Google\Model
{
  
  public const ALGORITHM_ALGORITHM_UNSPECIFIED = 'ALGORITHM_UNSPECIFIED';
  
  public const ALGORITHM_RSAMD5 = 'RSAMD5';
  
  public const ALGORITHM_DH = 'DH';
  
  public const ALGORITHM_DSA = 'DSA';
  
  public const ALGORITHM_ECC = 'ECC';
  
  public const ALGORITHM_RSASHA1 = 'RSASHA1';
  
  public const ALGORITHM_DSANSEC3SHA1 = 'DSANSEC3SHA1';
  
  public const ALGORITHM_RSASHA1NSEC3SHA1 = 'RSASHA1NSEC3SHA1';
  
  public const ALGORITHM_RSASHA256 = 'RSASHA256';
  
  public const ALGORITHM_RSASHA512 = 'RSASHA512';
  
  public const ALGORITHM_ECCGOST = 'ECCGOST';
  
  public const ALGORITHM_ECDSAP256SHA256 = 'ECDSAP256SHA256';
  
  public const ALGORITHM_ECDSAP384SHA384 = 'ECDSAP384SHA384';
  
  public const ALGORITHM_ED25519 = 'ED25519';
  
  public const ALGORITHM_ED448 = 'ED448';
  
  public const ALGORITHM_INDIRECT = 'INDIRECT';
  
  public const ALGORITHM_PRIVATEDNS = 'PRIVATEDNS';
  
  public const ALGORITHM_PRIVATEOID = 'PRIVATEOID';
  
  public const DIGEST_TYPE_DIGEST_TYPE_UNSPECIFIED = 'DIGEST_TYPE_UNSPECIFIED';
  
  public const DIGEST_TYPE_SHA1 = 'SHA1';
  
  public const DIGEST_TYPE_SHA256 = 'SHA256';
  
  public const DIGEST_TYPE_GOST3411 = 'GOST3411';
  
  public const DIGEST_TYPE_SHA384 = 'SHA384';
  
  public $algorithm;
  
  public $digest;
  
  public $digestType;
  
  public $keyTag;

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setDigestType($digestType)
  {
    $this->digestType = $digestType;
  }
  
  public function getDigestType()
  {
    return $this->digestType;
  }
  
  public function setKeyTag($keyTag)
  {
    $this->keyTag = $keyTag;
  }
  
  public function getKeyTag()
  {
    return $this->keyTag;
  }
}


class_alias(DsRecord::class, 'Google_Service_CloudDomains_DsRecord');
