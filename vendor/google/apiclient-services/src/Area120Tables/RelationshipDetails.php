<?php


namespace Google\Service\Area120Tables;

class RelationshipDetails extends \Google\Model
{
  
  public $linkedTable;

  
  public function setLinkedTable($linkedTable)
  {
    $this->linkedTable = $linkedTable;
  }
  
  public function getLinkedTable()
  {
    return $this->linkedTable;
  }
}


class_alias(RelationshipDetails::class, 'Google_Service_Area120Tables_RelationshipDetails');
