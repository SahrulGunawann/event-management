<?php


namespace Google\Service\Firestore;

class StructuredQuery extends \Google\Collection
{
  protected $collection_key = 'orderBy';
  protected $endAtType = Cursor::class;
  protected $endAtDataType = '';
  protected $findNearestType = FindNearest::class;
  protected $findNearestDataType = '';
  protected $fromType = CollectionSelector::class;
  protected $fromDataType = 'array';
  
  public $limit;
  
  public $offset;
  protected $orderByType = Order::class;
  protected $orderByDataType = 'array';
  protected $selectType = Projection::class;
  protected $selectDataType = '';
  protected $startAtType = Cursor::class;
  protected $startAtDataType = '';
  protected $whereType = Filter::class;
  protected $whereDataType = '';

  
  public function setEndAt(Cursor $endAt)
  {
    $this->endAt = $endAt;
  }
  
  public function getEndAt()
  {
    return $this->endAt;
  }
  
  public function setFindNearest(FindNearest $findNearest)
  {
    $this->findNearest = $findNearest;
  }
  
  public function getFindNearest()
  {
    return $this->findNearest;
  }
  
  public function setFrom($from)
  {
    $this->from = $from;
  }
  
  public function getFrom()
  {
    return $this->from;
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
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setSelect(Projection $select)
  {
    $this->select = $select;
  }
  
  public function getSelect()
  {
    return $this->select;
  }
  
  public function setStartAt(Cursor $startAt)
  {
    $this->startAt = $startAt;
  }
  
  public function getStartAt()
  {
    return $this->startAt;
  }
  
  public function setWhere(Filter $where)
  {
    $this->where = $where;
  }
  
  public function getWhere()
  {
    return $this->where;
  }
}


class_alias(StructuredQuery::class, 'Google_Service_Firestore_StructuredQuery');
