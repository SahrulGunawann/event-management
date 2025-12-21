<?php


namespace Google\Service\CloudHealthcare;

class GoogleCloudHealthcareV1ConsentPolicy extends \Google\Collection
{
  protected $collection_key = 'resourceAttributes';
  protected $authorizationRuleType = Expr::class;
  protected $authorizationRuleDataType = '';
  protected $resourceAttributesType = Attribute::class;
  protected $resourceAttributesDataType = 'array';

  
  public function setAuthorizationRule(Expr $authorizationRule)
  {
    $this->authorizationRule = $authorizationRule;
  }
  
  public function getAuthorizationRule()
  {
    return $this->authorizationRule;
  }
  
  public function setResourceAttributes($resourceAttributes)
  {
    $this->resourceAttributes = $resourceAttributes;
  }
  
  public function getResourceAttributes()
  {
    return $this->resourceAttributes;
  }
}


class_alias(GoogleCloudHealthcareV1ConsentPolicy::class, 'Google_Service_CloudHealthcare_GoogleCloudHealthcareV1ConsentPolicy');
