<?php


namespace Google\Service\Monitoring;

class NotificationChannel extends \Google\Collection
{
  
  public const VERIFICATION_STATUS_VERIFICATION_STATUS_UNSPECIFIED = 'VERIFICATION_STATUS_UNSPECIFIED';
  
  public const VERIFICATION_STATUS_UNVERIFIED = 'UNVERIFIED';
  
  public const VERIFICATION_STATUS_VERIFIED = 'VERIFIED';
  protected $collection_key = 'mutationRecords';
  protected $creationRecordType = MutationRecord::class;
  protected $creationRecordDataType = '';
  
  public $description;
  
  public $displayName;
  
  public $enabled;
  
  public $labels;
  protected $mutationRecordsType = MutationRecord::class;
  protected $mutationRecordsDataType = 'array';
  
  public $name;
  
  public $type;
  
  public $userLabels;
  
  public $verificationStatus;

  
  public function setCreationRecord(MutationRecord $creationRecord)
  {
    $this->creationRecord = $creationRecord;
  }
  
  public function getCreationRecord()
  {
    return $this->creationRecord;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMutationRecords($mutationRecords)
  {
    $this->mutationRecords = $mutationRecords;
  }
  
  public function getMutationRecords()
  {
    return $this->mutationRecords;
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
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
  
  public function setVerificationStatus($verificationStatus)
  {
    $this->verificationStatus = $verificationStatus;
  }
  
  public function getVerificationStatus()
  {
    return $this->verificationStatus;
  }
}


class_alias(NotificationChannel::class, 'Google_Service_Monitoring_NotificationChannel');
