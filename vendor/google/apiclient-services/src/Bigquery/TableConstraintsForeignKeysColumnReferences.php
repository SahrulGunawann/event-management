<?php


namespace Google\Service\Bigquery;

class TableConstraintsForeignKeysColumnReferences extends \Google\Model
{
  
  public $referencedColumn;
  
  public $referencingColumn;

  
  public function setReferencedColumn($referencedColumn)
  {
    $this->referencedColumn = $referencedColumn;
  }
  
  public function getReferencedColumn()
  {
    return $this->referencedColumn;
  }
  
  public function setReferencingColumn($referencingColumn)
  {
    $this->referencingColumn = $referencingColumn;
  }
  
  public function getReferencingColumn()
  {
    return $this->referencingColumn;
  }
}


class_alias(TableConstraintsForeignKeysColumnReferences::class, 'Google_Service_Bigquery_TableConstraintsForeignKeysColumnReferences');
