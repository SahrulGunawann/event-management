<?php


namespace Google\Service\DatabaseMigrationService;

class ViewEntity extends \Google\Collection
{
  protected $collection_key = 'constraints';
  protected $constraintsType = ConstraintEntity::class;
  protected $constraintsDataType = 'array';
  
  public $customFeatures;
  
  public $sqlCode;

  
  public function setConstraints($constraints)
  {
    $this->constraints = $constraints;
  }
  
  public function getConstraints()
  {
    return $this->constraints;
  }
  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
  }
  
  public function setSqlCode($sqlCode)
  {
    $this->sqlCode = $sqlCode;
  }
  
  public function getSqlCode()
  {
    return $this->sqlCode;
  }
}


class_alias(ViewEntity::class, 'Google_Service_DatabaseMigrationService_ViewEntity');
