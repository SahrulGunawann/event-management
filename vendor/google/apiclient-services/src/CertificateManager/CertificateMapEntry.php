<?php


namespace Google\Service\CertificateManager;

class CertificateMapEntry extends \Google\Collection
{
  
  public const MATCHER_MATCHER_UNSPECIFIED = 'MATCHER_UNSPECIFIED';
  
  public const MATCHER_PRIMARY = 'PRIMARY';
  
  public const STATE_SERVING_STATE_UNSPECIFIED = 'SERVING_STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_PENDING = 'PENDING';
  protected $collection_key = 'certificates';
  
  public $certificates;
  
  public $createTime;
  
  public $description;
  
  public $hostname;
  
  public $labels;
  
  public $matcher;
  
  public $name;
  
  public $state;
  
  public $updateTime;

  
  public function setCertificates($certificates)
  {
    $this->certificates = $certificates;
  }
  
  public function getCertificates()
  {
    return $this->certificates;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMatcher($matcher)
  {
    $this->matcher = $matcher;
  }
  
  public function getMatcher()
  {
    return $this->matcher;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(CertificateMapEntry::class, 'Google_Service_CertificateManager_CertificateMapEntry');
