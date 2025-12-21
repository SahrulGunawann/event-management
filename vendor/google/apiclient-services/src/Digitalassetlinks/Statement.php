<?php


namespace Google\Service\Digitalassetlinks;

class Statement extends \Google\Model
{
  
  public $relation;
  
  public $relationExtensions;
  protected $sourceType = Asset::class;
  protected $sourceDataType = '';
  protected $targetType = Asset::class;
  protected $targetDataType = '';

  
  public function setRelation($relation)
  {
    $this->relation = $relation;
  }
  
  public function getRelation()
  {
    return $this->relation;
  }
  
  public function setRelationExtensions($relationExtensions)
  {
    $this->relationExtensions = $relationExtensions;
  }
  
  public function getRelationExtensions()
  {
    return $this->relationExtensions;
  }
  
  public function setSource(Asset $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setTarget(Asset $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(Statement::class, 'Google_Service_Digitalassetlinks_Statement');
