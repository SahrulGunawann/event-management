<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesEnvironment extends \Google\Model
{
  
  public const TYPE_ENVIRONMENT_TYPE_UNSPECIFIED = 'ENVIRONMENT_TYPE_UNSPECIFIED';
  
  public const TYPE_PRODUCTION = 'PRODUCTION';
  
  public const TYPE_STAGING = 'STAGING';
  
  public const TYPE_TEST = 'TEST';
  
  public const TYPE_DEVELOPMENT = 'DEVELOPMENT';
  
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


class_alias(GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesEnvironment::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesEnvironment');
