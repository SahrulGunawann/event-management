<?php


namespace Google\Service\Datastore;

class Query extends \Google\Collection
{
  protected $collection_key = 'projection';
  protected $distinctOnType = PropertyReference::class;
  protected $distinctOnDataType = 'array';
  
  public $endCursor;
  protected $filterType = Filter::class;
  protected $filterDataType = '';
  protected $findNearestType = FindNearest::class;
  protected $findNearestDataType = '';
  protected $kindType = KindExpression::class;
  protected $kindDataType = 'array';
  
  public $limit;
  
  public $offset;
  protected $orderType = PropertyOrder::class;
  protected $orderDataType = 'array';
  protected $projectionType = Projection::class;
  protected $projectionDataType = 'array';
  
  public $startCursor;

  
  public function setDistinctOn($distinctOn)
  {
    $this->distinctOn = $distinctOn;
  }
  
  public function getDistinctOn()
  {
    return $this->distinctOn;
  }
  
  public function setEndCursor($endCursor)
  {
    $this->endCursor = $endCursor;
  }
  
  public function getEndCursor()
  {
    return $this->endCursor;
  }
  
  public function setFilter(Filter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setFindNearest(FindNearest $findNearest)
  {
    $this->findNearest = $findNearest;
  }
  
  public function getFindNearest()
  {
    return $this->findNearest;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setOrder($order)
  {
    $this->order = $order;
  }
  
  public function getOrder()
  {
    return $this->order;
  }
  
  public function setProjection($projection)
  {
    $this->projection = $projection;
  }
  
  public function getProjection()
  {
    return $this->projection;
  }
  
  public function setStartCursor($startCursor)
  {
    $this->startCursor = $startCursor;
  }
  
  public function getStartCursor()
  {
    return $this->startCursor;
  }
}


class_alias(Query::class, 'Google_Service_Datastore_Query');
