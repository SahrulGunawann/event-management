<?php


namespace Google\Service\Dataform;

class ComputeRepositoryAccessTokenStatusResponse extends \Google\Model
{
  
  public const TOKEN_STATUS_TOKEN_STATUS_UNSPECIFIED = 'TOKEN_STATUS_UNSPECIFIED';
  
  public const TOKEN_STATUS_NOT_FOUND = 'NOT_FOUND';
  
  public const TOKEN_STATUS_INVALID = 'INVALID';
  
  public const TOKEN_STATUS_VALID = 'VALID';
  
  public $tokenStatus;

  
  public function setTokenStatus($tokenStatus)
  {
    $this->tokenStatus = $tokenStatus;
  }
  
  public function getTokenStatus()
  {
    return $this->tokenStatus;
  }
}


class_alias(ComputeRepositoryAccessTokenStatusResponse::class, 'Google_Service_Dataform_ComputeRepositoryAccessTokenStatusResponse');
