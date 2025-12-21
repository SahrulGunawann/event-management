<?php


namespace Google\Service\CloudSecurityToken;

class GoogleIdentityStsV1betaAccessBoundary extends \Google\Collection
{
  protected $collection_key = 'accessBoundaryRules';
  protected $accessBoundaryRulesType = GoogleIdentityStsV1betaAccessBoundaryRule::class;
  protected $accessBoundaryRulesDataType = 'array';

  
  public function setAccessBoundaryRules($accessBoundaryRules)
  {
    $this->accessBoundaryRules = $accessBoundaryRules;
  }
  
  public function getAccessBoundaryRules()
  {
    return $this->accessBoundaryRules;
  }
}


class_alias(GoogleIdentityStsV1betaAccessBoundary::class, 'Google_Service_CloudSecurityToken_GoogleIdentityStsV1betaAccessBoundary');
