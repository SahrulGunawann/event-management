<?php


namespace Google\Service\VMMigrationService;

class AwsSourceDetails extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  protected $collection_key = 'inventoryTagList';
  protected $accessKeyCredsType = AccessKeyCredentials::class;
  protected $accessKeyCredsDataType = '';
  
  public $awsRegion;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $inventorySecurityGroupNames;
  protected $inventoryTagListType = Tag::class;
  protected $inventoryTagListDataType = 'array';
  
  public $migrationResourcesUserTags;
  
  public $publicIp;
  
  public $state;

  
  public function setAccessKeyCreds(AccessKeyCredentials $accessKeyCreds)
  {
    $this->accessKeyCreds = $accessKeyCreds;
  }
  
  public function getAccessKeyCreds()
  {
    return $this->accessKeyCreds;
  }
  
  public function setAwsRegion($awsRegion)
  {
    $this->awsRegion = $awsRegion;
  }
  
  public function getAwsRegion()
  {
    return $this->awsRegion;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setInventorySecurityGroupNames($inventorySecurityGroupNames)
  {
    $this->inventorySecurityGroupNames = $inventorySecurityGroupNames;
  }
  
  public function getInventorySecurityGroupNames()
  {
    return $this->inventorySecurityGroupNames;
  }
  
  public function setInventoryTagList($inventoryTagList)
  {
    $this->inventoryTagList = $inventoryTagList;
  }
  
  public function getInventoryTagList()
  {
    return $this->inventoryTagList;
  }
  
  public function setMigrationResourcesUserTags($migrationResourcesUserTags)
  {
    $this->migrationResourcesUserTags = $migrationResourcesUserTags;
  }
  
  public function getMigrationResourcesUserTags()
  {
    return $this->migrationResourcesUserTags;
  }
  
  public function setPublicIp($publicIp)
  {
    $this->publicIp = $publicIp;
  }
  
  public function getPublicIp()
  {
    return $this->publicIp;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(AwsSourceDetails::class, 'Google_Service_VMMigrationService_AwsSourceDetails');
