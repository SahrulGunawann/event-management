<?php


namespace Google\Service\CloudSupport;

class CloudsupportCase extends \Google\Collection
{
  
  public const PRIORITY_PRIORITY_UNSPECIFIED = 'PRIORITY_UNSPECIFIED';
  
  public const PRIORITY_P0 = 'P0';
  
  public const PRIORITY_P1 = 'P1';
  
  public const PRIORITY_P2 = 'P2';
  
  public const PRIORITY_P3 = 'P3';
  
  public const PRIORITY_P4 = 'P4';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_NEW = 'NEW';
  
  public const STATE_IN_PROGRESS_GOOGLE_SUPPORT = 'IN_PROGRESS_GOOGLE_SUPPORT';
  
  public const STATE_ACTION_REQUIRED = 'ACTION_REQUIRED';
  
  public const STATE_SOLUTION_PROVIDED = 'SOLUTION_PROVIDED';
  
  public const STATE_CLOSED = 'CLOSED';
  protected $collection_key = 'subscriberEmailAddresses';
  protected $classificationType = CaseClassification::class;
  protected $classificationDataType = '';
  
  public $contactEmail;
  
  public $createTime;
  protected $creatorType = Actor::class;
  protected $creatorDataType = '';
  
  public $description;
  
  public $displayName;
  
  public $escalated;
  
  public $languageCode;
  
  public $name;
  
  public $priority;
  
  public $state;
  
  public $subscriberEmailAddresses;
  
  public $testCase;
  
  public $timeZone;
  
  public $updateTime;

  
  public function setClassification(CaseClassification $classification)
  {
    $this->classification = $classification;
  }
  
  public function getClassification()
  {
    return $this->classification;
  }
  
  public function setContactEmail($contactEmail)
  {
    $this->contactEmail = $contactEmail;
  }
  
  public function getContactEmail()
  {
    return $this->contactEmail;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator(Actor $creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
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
  
  public function setEscalated($escalated)
  {
    $this->escalated = $escalated;
  }
  
  public function getEscalated()
  {
    return $this->escalated;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubscriberEmailAddresses($subscriberEmailAddresses)
  {
    $this->subscriberEmailAddresses = $subscriberEmailAddresses;
  }
  
  public function getSubscriberEmailAddresses()
  {
    return $this->subscriberEmailAddresses;
  }
  
  public function setTestCase($testCase)
  {
    $this->testCase = $testCase;
  }
  
  public function getTestCase()
  {
    return $this->testCase;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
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


class_alias(CloudsupportCase::class, 'Google_Service_CloudSupport_CloudsupportCase');
