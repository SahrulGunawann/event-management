<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCustomerClient extends \Google\Collection
{
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_CANCELED = 'CANCELED';
  
  public const STATUS_SUSPENDED = 'SUSPENDED';
  
  public const STATUS_CLOSED = 'CLOSED';
  protected $collection_key = 'appliedLabels';
  
  public $appliedLabels;
  
  public $clientCustomer;
  
  public $currencyCode;
  
  public $descriptiveName;
  
  public $hidden;
  
  public $id;
  
  public $level;
  
  public $manager;
  
  public $resourceName;
  
  public $status;
  
  public $testAccount;
  
  public $timeZone;

  
  public function setAppliedLabels($appliedLabels)
  {
    $this->appliedLabels = $appliedLabels;
  }
  
  public function getAppliedLabels()
  {
    return $this->appliedLabels;
  }
  
  public function setClientCustomer($clientCustomer)
  {
    $this->clientCustomer = $clientCustomer;
  }
  
  public function getClientCustomer()
  {
    return $this->clientCustomer;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDescriptiveName($descriptiveName)
  {
    $this->descriptiveName = $descriptiveName;
  }
  
  public function getDescriptiveName()
  {
    return $this->descriptiveName;
  }
  
  public function setHidden($hidden)
  {
    $this->hidden = $hidden;
  }
  
  public function getHidden()
  {
    return $this->hidden;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
  
  public function setManager($manager)
  {
    $this->manager = $manager;
  }
  
  public function getManager()
  {
    return $this->manager;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTestAccount($testAccount)
  {
    $this->testAccount = $testAccount;
  }
  
  public function getTestAccount()
  {
    return $this->testAccount;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCustomerClient::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCustomerClient');
