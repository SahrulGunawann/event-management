<?php


namespace Google\Service\CloudDomains;

class RetrieveGoogleDomainsDnsRecordsResponse extends \Google\Collection
{
  protected $collection_key = 'rrset';
  
  public $nextPageToken;
  protected $rrsetType = ResourceRecordSet::class;
  protected $rrsetDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRrset($rrset)
  {
    $this->rrset = $rrset;
  }
  
  public function getRrset()
  {
    return $this->rrset;
  }
}


class_alias(RetrieveGoogleDomainsDnsRecordsResponse::class, 'Google_Service_CloudDomains_RetrieveGoogleDomainsDnsRecordsResponse');
