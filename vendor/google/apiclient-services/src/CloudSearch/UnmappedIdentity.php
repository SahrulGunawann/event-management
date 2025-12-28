<?php


namespace Google\Service\CloudSearch;

class UnmappedIdentity extends \Google\Model
{
  
  public const RESOLUTION_STATUS_CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const RESOLUTION_STATUS_CODE_NOT_FOUND = 'NOT_FOUND';
  
  public const RESOLUTION_STATUS_CODE_IDENTITY_SOURCE_NOT_FOUND = 'IDENTITY_SOURCE_NOT_FOUND';
  
  public const RESOLUTION_STATUS_CODE_IDENTITY_SOURCE_MISCONFIGURED = 'IDENTITY_SOURCE_MISCONFIGURED';
  
  public const RESOLUTION_STATUS_CODE_TOO_MANY_MAPPINGS_FOUND = 'TOO_MANY_MAPPINGS_FOUND';
  
  public const RESOLUTION_STATUS_CODE_INTERNAL_ERROR = 'INTERNAL_ERROR';
  protected $externalIdentityType = Principal::class;
  protected $externalIdentityDataType = '';
  
  public $resolutionStatusCode;

  
  public function setExternalIdentity(Principal $externalIdentity)
  {
    $this->externalIdentity = $externalIdentity;
  }
  
  public function getExternalIdentity()
  {
    return $this->externalIdentity;
  }
  
  public function setResolutionStatusCode($resolutionStatusCode)
  {
    $this->resolutionStatusCode = $resolutionStatusCode;
  }
  
  public function getResolutionStatusCode()
  {
    return $this->resolutionStatusCode;
  }
}


class_alias(UnmappedIdentity::class, 'Google_Service_CloudSearch_UnmappedIdentity');
