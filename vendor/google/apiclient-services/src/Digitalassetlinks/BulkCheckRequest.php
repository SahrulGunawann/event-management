<?php


namespace Google\Service\Digitalassetlinks;

class BulkCheckRequest extends \Google\Collection
{
  protected $collection_key = 'statements';
  
  public $defaultRelation;
  protected $defaultSourceType = Asset::class;
  protected $defaultSourceDataType = '';
  protected $defaultTargetType = Asset::class;
  protected $defaultTargetDataType = '';
  
  public $returnRelationExtensions;
  protected $statementsType = StatementTemplate::class;
  protected $statementsDataType = 'array';

  
  public function setDefaultRelation($defaultRelation)
  {
    $this->defaultRelation = $defaultRelation;
  }
  
  public function getDefaultRelation()
  {
    return $this->defaultRelation;
  }
  
  public function setDefaultSource(Asset $defaultSource)
  {
    $this->defaultSource = $defaultSource;
  }
  
  public function getDefaultSource()
  {
    return $this->defaultSource;
  }
  
  public function setDefaultTarget(Asset $defaultTarget)
  {
    $this->defaultTarget = $defaultTarget;
  }
  
  public function getDefaultTarget()
  {
    return $this->defaultTarget;
  }
  
  public function setReturnRelationExtensions($returnRelationExtensions)
  {
    $this->returnRelationExtensions = $returnRelationExtensions;
  }
  
  public function getReturnRelationExtensions()
  {
    return $this->returnRelationExtensions;
  }
  
  public function setStatements($statements)
  {
    $this->statements = $statements;
  }
  
  public function getStatements()
  {
    return $this->statements;
  }
}


class_alias(BulkCheckRequest::class, 'Google_Service_Digitalassetlinks_BulkCheckRequest');
