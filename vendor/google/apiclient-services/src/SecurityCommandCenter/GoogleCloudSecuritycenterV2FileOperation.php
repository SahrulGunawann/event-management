<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2FileOperation extends \Google\Model
{
  
  public const TYPE_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  
  public const TYPE_OPEN = 'OPEN';
  
  public const TYPE_READ = 'READ';
  
  public const TYPE_RENAME = 'RENAME';
  
  public const TYPE_WRITE = 'WRITE';
  
  public const TYPE_EXECUTE = 'EXECUTE';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudSecuritycenterV2FileOperation::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2FileOperation');
