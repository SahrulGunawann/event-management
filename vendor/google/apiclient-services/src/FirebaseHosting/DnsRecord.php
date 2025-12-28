<?php


namespace Google\Service\FirebaseHosting;

class DnsRecord extends \Google\Model
{
  
  public const REQUIRED_ACTION_NONE = 'NONE';
  
  public const REQUIRED_ACTION_ADD = 'ADD';
  
  public const REQUIRED_ACTION_REMOVE = 'REMOVE';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_A = 'A';
  
  public const TYPE_CNAME = 'CNAME';
  
  public const TYPE_TXT = 'TXT';
  
  public const TYPE_AAAA = 'AAAA';
  
  public const TYPE_CAA = 'CAA';
  
  public $domainName;
  
  public $rdata;
  
  public $requiredAction;
  
  public $type;

  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setRdata($rdata)
  {
    $this->rdata = $rdata;
  }
  
  public function getRdata()
  {
    return $this->rdata;
  }
  
  public function setRequiredAction($requiredAction)
  {
    $this->requiredAction = $requiredAction;
  }
  
  public function getRequiredAction()
  {
    return $this->requiredAction;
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


class_alias(DnsRecord::class, 'Google_Service_FirebaseHosting_DnsRecord');
