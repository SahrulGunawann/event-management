<?php


namespace Google\Service\OrgPolicyAPI;

class GoogleCloudOrgpolicyV2ConstraintBooleanConstraint extends \Google\Model
{
  protected $customConstraintDefinitionType = GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinition::class;
  protected $customConstraintDefinitionDataType = '';

  
  public function setCustomConstraintDefinition(GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinition $customConstraintDefinition)
  {
    $this->customConstraintDefinition = $customConstraintDefinition;
  }
  
  public function getCustomConstraintDefinition()
  {
    return $this->customConstraintDefinition;
  }
}


class_alias(GoogleCloudOrgpolicyV2ConstraintBooleanConstraint::class, 'Google_Service_OrgPolicyAPI_GoogleCloudOrgpolicyV2ConstraintBooleanConstraint');
