<?php


namespace Google\Service\ArtifactRegistry;

class GoogleDevtoolsArtifactregistryV1Rule extends \Google\Model
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_ALLOW = 'ALLOW';
  
  public const ACTION_DENY = 'DENY';
  
  public const OPERATION_OPERATION_UNSPECIFIED = 'OPERATION_UNSPECIFIED';
  
  public const OPERATION_DOWNLOAD = 'DOWNLOAD';
  
  public $action;
  protected $conditionType = Expr::class;
  protected $conditionDataType = '';
  
  public $name;
  
  public $operation;
  
  public $packageId;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCondition(Expr $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setPackageId($packageId)
  {
    $this->packageId = $packageId;
  }
  
  public function getPackageId()
  {
    return $this->packageId;
  }
}


class_alias(GoogleDevtoolsArtifactregistryV1Rule::class, 'Google_Service_ArtifactRegistry_GoogleDevtoolsArtifactregistryV1Rule');
