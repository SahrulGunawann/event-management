<?php


namespace Google\Service\FirebaseAppHosting;

class DnsRecordSet extends \Google\Collection
{
  protected $collection_key = 'records';
  protected $checkErrorType = Status::class;
  protected $checkErrorDataType = '';
  
  public $domainName;
  protected $recordsType = DnsRecord::class;
  protected $recordsDataType = 'array';

  
  public function setCheckError(Status $checkError)
  {
    $this->checkError = $checkError;
  }
  
  public function getCheckError()
  {
    return $this->checkError;
  }
  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setRecords($records)
  {
    $this->records = $records;
  }
  
  public function getRecords()
  {
    return $this->records;
  }
}


class_alias(DnsRecordSet::class, 'Google_Service_FirebaseAppHosting_DnsRecordSet');
