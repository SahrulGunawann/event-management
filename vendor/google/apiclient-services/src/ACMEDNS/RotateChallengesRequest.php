<?php


namespace Google\Service\ACMEDNS;

class RotateChallengesRequest extends \Google\Collection
{
  protected $collection_key = 'recordsToRemove';
  
  public $accessToken;
  
  public $keepExpiredRecords;
  protected $recordsToAddType = AcmeTxtRecord::class;
  protected $recordsToAddDataType = 'array';
  protected $recordsToRemoveType = AcmeTxtRecord::class;
  protected $recordsToRemoveDataType = 'array';

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setKeepExpiredRecords($keepExpiredRecords)
  {
    $this->keepExpiredRecords = $keepExpiredRecords;
  }
  
  public function getKeepExpiredRecords()
  {
    return $this->keepExpiredRecords;
  }
  
  public function setRecordsToAdd($recordsToAdd)
  {
    $this->recordsToAdd = $recordsToAdd;
  }
  
  public function getRecordsToAdd()
  {
    return $this->recordsToAdd;
  }
  
  public function setRecordsToRemove($recordsToRemove)
  {
    $this->recordsToRemove = $recordsToRemove;
  }
  
  public function getRecordsToRemove()
  {
    return $this->recordsToRemove;
  }
}


class_alias(RotateChallengesRequest::class, 'Google_Service_ACMEDNS_RotateChallengesRequest');
