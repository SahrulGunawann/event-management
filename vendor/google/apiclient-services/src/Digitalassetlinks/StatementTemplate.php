<?php


namespace Google\Service\Digitalassetlinks;

class StatementTemplate extends \Google\Model
{
  
  public $relation;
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


class_alias(StatementTemplate::class, 'Google_Service_Digitalassetlinks_StatementTemplate');
