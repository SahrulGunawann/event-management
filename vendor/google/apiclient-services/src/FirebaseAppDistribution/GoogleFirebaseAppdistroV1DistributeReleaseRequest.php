<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1DistributeReleaseRequest extends \Google\Collection
{
  protected $collection_key = 'testerEmails';
  
  public $groupAliases;
  
  public $testerEmails;

  
  public function setGroupAliases($groupAliases)
  {
    $this->groupAliases = $groupAliases;
  }
  
  public function getGroupAliases()
  {
    return $this->groupAliases;
  }
  
  public function setTesterEmails($testerEmails)
  {
    $this->testerEmails = $testerEmails;
  }
  
  public function getTesterEmails()
  {
    return $this->testerEmails;
  }
}


class_alias(GoogleFirebaseAppdistroV1DistributeReleaseRequest::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1DistributeReleaseRequest');
