<?php


namespace Google\Service\Firestore;

class QueryTarget extends \Google\Model
{
  
  public $parent;
  protected $structuredQueryType = StructuredQuery::class;
  protected $structuredQueryDataType = '';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setStructuredQuery(StructuredQuery $structuredQuery)
  {
    $this->structuredQuery = $structuredQuery;
  }
  
  public function getStructuredQuery()
  {
    return $this->structuredQuery;
  }
}


class_alias(QueryTarget::class, 'Google_Service_Firestore_QueryTarget');
