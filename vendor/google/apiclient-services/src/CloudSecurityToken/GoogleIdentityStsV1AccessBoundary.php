<?php


namespace Google\Service\CloudSecurityToken;

class GoogleIdentityStsV1AccessBoundary extends \Google\Collection
{
  protected $collection_key = 'accessBoundaryRules';
  protected $accessBoundaryRulesType = GoogleIdentityStsV1AccessBoundaryRule::class;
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


class_alias(GoogleIdentityStsV1AccessBoundary::class, 'Google_Service_CloudSecurityToken_GoogleIdentityStsV1AccessBoundary');
