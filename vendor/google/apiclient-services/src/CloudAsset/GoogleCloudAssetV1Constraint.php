<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1Constraint extends \Google\Model
{
  
  public const CONSTRAINT_DEFAULT_CONSTRAINT_DEFAULT_UNSPECIFIED = 'CONSTRAINT_DEFAULT_UNSPECIFIED';
  
  public const CONSTRAINT_DEFAULT_ALLOW = 'ALLOW';
  
  public const CONSTRAINT_DEFAULT_DENY = 'DENY';
  protected $booleanConstraintType = GoogleCloudAssetV1BooleanConstraint::class;
  protected $booleanConstraintDataType = '';
  
  public $constraintDefault;
  
  public $description;
  
  public $displayName;
  protected $listConstraintType = GoogleCloudAssetV1ListConstraint::class;
  protected $listConstraintDataType = '';
  
  public $name;

  
  public function setBooleanConstraint(GoogleCloudAssetV1BooleanConstraint $booleanConstraint)
  {
    $this->booleanConstraint = $booleanConstraint;
  }
  
  public function getBooleanConstraint()
  {
    return $this->booleanConstraint;
  }
  
  public function setConstraintDefault($constraintDefault)
  {
    $this->constraintDefault = $constraintDefault;
  }
  
  public function getConstraintDefault()
  {
    return $this->constraintDefault;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setListConstraint(GoogleCloudAssetV1ListConstraint $listConstraint)
  {
    $this->listConstraint = $listConstraint;
  }
  
  public function getListConstraint()
  {
    return $this->listConstraint;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudAssetV1Constraint::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1Constraint');
