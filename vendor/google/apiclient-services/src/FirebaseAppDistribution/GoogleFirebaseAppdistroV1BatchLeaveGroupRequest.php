<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1BatchLeaveGroupRequest extends \Google\Collection
{
  protected $collection_key = 'emails';
  
  public $emails;

  
  public function setEmails($emails)
  {
    $this->emails = $emails;
  }
  
  public function getEmails()
  {
    return $this->emails;
  }
}


class_alias(GoogleFirebaseAppdistroV1BatchLeaveGroupRequest::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1BatchLeaveGroupRequest');
