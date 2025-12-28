<?php


namespace Google\Service\Area120Tables;

class LookupDetails extends \Google\Model
{
  
  public $relationshipColumn;
  
  public $relationshipColumnId;

  
  public function setRelationshipColumn($relationshipColumn)
  {
    $this->relationshipColumn = $relationshipColumn;
  }
  
  public function getRelationshipColumn()
  {
    return $this->relationshipColumn;
  }
  
  public function setRelationshipColumnId($relationshipColumnId)
  {
    $this->relationshipColumnId = $relationshipColumnId;
  }
  
  public function getRelationshipColumnId()
  {
    return $this->relationshipColumnId;
  }
}


class_alias(LookupDetails::class, 'Google_Service_Area120Tables_LookupDetails');
