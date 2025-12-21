<?php


namespace Google\Service\CertificateAuthorityService;

class CertificateRevocationList extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_SUPERSEDED = 'SUPERSEDED';
  protected $collection_key = 'revokedCertificates';
  
  public $accessUrl;
  
  public $createTime;
  
  public $labels;
  
  public $name;
  
  public $pemCrl;
  
  public $revisionId;
  protected $revokedCertificatesType = RevokedCertificate::class;
  protected $revokedCertificatesDataType = 'array';
  
  public $sequenceNumber;
  
  public $state;
  
  public $updateTime;

  
  public function setAccessUrl($accessUrl)
  {
    $this->accessUrl = $accessUrl;
  }
  
  public function getAccessUrl()
  {
    return $this->accessUrl;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setPemCrl($pemCrl)
  {
    $this->pemCrl = $pemCrl;
  }
  
  public function getPemCrl()
  {
    return $this->pemCrl;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setRevokedCertificates($revokedCertificates)
  {
    $this->revokedCertificates = $revokedCertificates;
  }
  
  public function getRevokedCertificates()
  {
    return $this->revokedCertificates;
  }
  
  public function setSequenceNumber($sequenceNumber)
  {
    $this->sequenceNumber = $sequenceNumber;
  }
  
  public function getSequenceNumber()
  {
    return $this->sequenceNumber;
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


class_alias(CertificateRevocationList::class, 'Google_Service_CertificateAuthorityService_CertificateRevocationList');
