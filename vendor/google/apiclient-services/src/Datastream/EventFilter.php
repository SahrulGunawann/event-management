<?php


namespace Google\Service\Datastream;

class EventFilter extends \Google\Model
{
  
  public $sqlWhereClause;

  
  public function setSqlWhereClause($sqlWhereClause)
  {
    $this->sqlWhereClause = $sqlWhereClause;
  }
  
  public function getSqlWhereClause()
  {
    return $this->sqlWhereClause;
  }
}


class_alias(EventFilter::class, 'Google_Service_Datastream_EventFilter');
