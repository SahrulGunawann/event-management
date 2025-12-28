<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesCriticality extends \Google\Model
{
  
  public const TYPE_CRITICALITY_TYPE_UNSPECIFIED = 'CRITICALITY_TYPE_UNSPECIFIED';
  
  public const TYPE_MISSION_CRITICAL = 'MISSION_CRITICAL';
  
  public const TYPE_HIGH = 'HIGH';
  
  public const TYPE_MEDIUM = 'MEDIUM';
  
  public const TYPE_LOW = 'LOW';
  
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


class_alias(GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesCriticality::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesCriticality');
