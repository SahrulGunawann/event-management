<?php


namespace Google\Service\Firestore;

class Aggregation extends \Google\Model
{
  
  public $alias;
  protected $avgType = Avg::class;
  protected $avgDataType = '';
  protected $countType = Count::class;
  protected $countDataType = '';
  protected $sumType = Sum::class;
  protected $sumDataType = '';

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
  
  public function setAvg(Avg $avg)
  {
    $this->avg = $avg;
  }
  
  public function getAvg()
  {
    return $this->avg;
  }
  
  public function setCount(Count $count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setSum(Sum $sum)
  {
    $this->sum = $sum;
  }
  
  public function getSum()
  {
    return $this->sum;
  }
}


class_alias(Aggregation::class, 'Google_Service_Firestore_Aggregation');
