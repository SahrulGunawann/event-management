<?php


namespace Google\Service\Spanner;

class ShortRepresentation extends \Google\Model
{
  
  public $description;
  
  public $subqueries;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setSubqueries($subqueries)
  {
    $this->subqueries = $subqueries;
  }
  
  public function getSubqueries()
  {
    return $this->subqueries;
  }
}


class_alias(ShortRepresentation::class, 'Google_Service_Spanner_ShortRepresentation');
