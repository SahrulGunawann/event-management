<?php


namespace Google\Service\Dns;

class DnsKey extends \Google\Collection
{
  public const ALGORITHM_rsasha1 = 'rsasha1';
  public const ALGORITHM_rsasha256 = 'rsasha256';
  public const ALGORITHM_rsasha512 = 'rsasha512';
  public const ALGORITHM_ecdsap256sha256 = 'ecdsap256sha256';
  public const ALGORITHM_ecdsap384sha384 = 'ecdsap384sha384';
  public const TYPE_keySigning = 'keySigning';
  public const TYPE_zoneSigning = 'zoneSigning';
  protected $collection_key = 'digests';
  
  public $algorithm;
  
  public $creationTime;
  
  public $description;
  protected $digestsType = DnsKeyDigest::class;
  protected $digestsDataType = 'array';
  
  public $id;
  
  public $isActive;
  
  public $keyLength;
  
  public $keyTag;
  
  public $kind;
  
  public $publicKey;
  
  public $type;

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDigests($digests)
  {
    $this->digests = $digests;
  }
  
  public function getDigests()
  {
    return $this->digests;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIsActive($isActive)
  {
    $this->isActive = $isActive;
  }
  
  public function getIsActive()
  {
    return $this->isActive;
  }
  
  public function setKeyLength($keyLength)
  {
    $this->keyLength = $keyLength;
  }
  
  public function getKeyLength()
  {
    return $this->keyLength;
  }
  
  public function setKeyTag($keyTag)
  {
    $this->keyTag = $keyTag;
  }
  
  public function getKeyTag()
  {
    return $this->keyTag;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPublicKey($publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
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


class_alias(DnsKey::class, 'Google_Service_Dns_DnsKey');
