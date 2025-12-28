<?php


namespace Google\Service\Dataflow;

class MetricUpdate extends \Google\Model
{
  
  public $boundedTrie;
  
  public $cumulative;
  
  public $distribution;
  
  public $gauge;
  
  public $internal;
  
  public $kind;
  
  public $meanCount;
  
  public $meanSum;
  protected $nameType = MetricStructuredName::class;
  protected $nameDataType = '';
  
  public $scalar;
  
  public $set;
  
  public $trie;
  
  public $updateTime;

  
  public function setBoundedTrie($boundedTrie)
  {
    $this->boundedTrie = $boundedTrie;
  }
  
  public function getBoundedTrie()
  {
    return $this->boundedTrie;
  }
  
  public function setCumulative($cumulative)
  {
    $this->cumulative = $cumulative;
  }
  
  public function getCumulative()
  {
    return $this->cumulative;
  }
  
  public function setDistribution($distribution)
  {
    $this->distribution = $distribution;
  }
  
  public function getDistribution()
  {
    return $this->distribution;
  }
  
  public function setGauge($gauge)
  {
    $this->gauge = $gauge;
  }
  
  public function getGauge()
  {
    return $this->gauge;
  }
  
  public function setInternal($internal)
  {
    $this->internal = $internal;
  }
  
  public function getInternal()
  {
    return $this->internal;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMeanCount($meanCount)
  {
    $this->meanCount = $meanCount;
  }
  
  public function getMeanCount()
  {
    return $this->meanCount;
  }
  
  public function setMeanSum($meanSum)
  {
    $this->meanSum = $meanSum;
  }
  
  public function getMeanSum()
  {
    return $this->meanSum;
  }
  
  public function setName(MetricStructuredName $name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScalar($scalar)
  {
    $this->scalar = $scalar;
  }
  
  public function getScalar()
  {
    return $this->scalar;
  }
  
  public function setSet($set)
  {
    $this->set = $set;
  }
  
  public function getSet()
  {
    return $this->set;
  }
  
  public function setTrie($trie)
  {
    $this->trie = $trie;
  }
  
  public function getTrie()
  {
    return $this->trie;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(MetricUpdate::class, 'Google_Service_Dataflow_MetricUpdate');
