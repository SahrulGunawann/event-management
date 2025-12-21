<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1BatchJoinGroupRequest extends \Google\Collection
{
  protected $collection_key = 'emails';
  
  public $createMissingTesters;
  
  public $emails;

  
  public function setCreateMissingTesters($createMissingTesters)
  {
    $this->createMissingTesters = $createMissingTesters;
  }
  
  public function getCreateMissingTesters()
  {
    return $this->createMissingTesters;
  }
  
  public function setEmails($emails)
  {
    $this->emails = $emails;
  }
  
  public function getEmails()
  {
    return $this->emails;
  }
}


class_alias(GoogleFirebaseAppdistroV1BatchJoinGroupRequest::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1BatchJoinGroupRequest');
