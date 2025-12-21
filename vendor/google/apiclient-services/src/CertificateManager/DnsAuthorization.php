<?php


namespace Google\Service\CertificateManager;

class DnsAuthorization extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_FIXED_RECORD = 'FIXED_RECORD';
  
  public const TYPE_PER_PROJECT_RECORD = 'PER_PROJECT_RECORD';
  
  public $createTime;
  
  public $description;
  protected $dnsResourceRecordType = DnsResourceRecord::class;
  protected $dnsResourceRecordDataType = '';
  
  public $domain;
  
  public $labels;
  
  public $name;
  
  public $type;
  
  public $updateTime;

  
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
  
  public function setDnsResourceRecord(DnsResourceRecord $dnsResourceRecord)
  {
    $this->dnsResourceRecord = $dnsResourceRecord;
  }
  
  public function getDnsResourceRecord()
  {
    return $this->dnsResourceRecord;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(DnsAuthorization::class, 'Google_Service_CertificateManager_DnsAuthorization');
