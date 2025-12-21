<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TokensInfo extends \Google\Collection
{
  protected $collection_key = 'tokens';
  
  public $role;
  
  public $tokenIds;
  
  public $tokens;

  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setTokenIds($tokenIds)
  {
    $this->tokenIds = $tokenIds;
  }
  
  public function getTokenIds()
  {
    return $this->tokenIds;
  }
  
  public function setTokens($tokens)
  {
    $this->tokens = $tokens;
  }
  
  public function getTokens()
  {
    return $this->tokens;
  }
}


class_alias(GoogleCloudAiplatformV1TokensInfo::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TokensInfo');
