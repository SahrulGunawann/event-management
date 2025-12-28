<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1RestrictAllowedResourcesRequest extends \Google\Model
{
  
  public const RESTRICTION_TYPE_RESTRICTION_TYPE_UNSPECIFIED = 'RESTRICTION_TYPE_UNSPECIFIED';
  
  public const RESTRICTION_TYPE_ALLOW_ALL_GCP_RESOURCES = 'ALLOW_ALL_GCP_RESOURCES';
  
  public const RESTRICTION_TYPE_ALLOW_COMPLIANT_RESOURCES = 'ALLOW_COMPLIANT_RESOURCES';
  
  public const RESTRICTION_TYPE_APPEND_COMPLIANT_RESOURCES = 'APPEND_COMPLIANT_RESOURCES';
  
  public $restrictionType;

  
  public function setRestrictionType($restrictionType)
  {
    $this->restrictionType = $restrictionType;
  }
  
  public function getRestrictionType()
  {
    return $this->restrictionType;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1RestrictAllowedResourcesRequest::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1RestrictAllowedResourcesRequest');
