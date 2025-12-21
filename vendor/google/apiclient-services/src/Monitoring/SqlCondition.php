<?php


namespace Google\Service\Monitoring;

class SqlCondition extends \Google\Model
{
  protected $booleanTestType = BooleanTest::class;
  protected $booleanTestDataType = '';
  protected $dailyType = Daily::class;
  protected $dailyDataType = '';
  protected $hourlyType = Hourly::class;
  protected $hourlyDataType = '';
  protected $minutesType = Minutes::class;
  protected $minutesDataType = '';
  
  public $query;
  protected $rowCountTestType = RowCountTest::class;
  protected $rowCountTestDataType = '';

  
  public function setBooleanTest(BooleanTest $booleanTest)
  {
    $this->booleanTest = $booleanTest;
  }
  
  public function getBooleanTest()
  {
    return $this->booleanTest;
  }
  
  public function setDaily(Daily $daily)
  {
    $this->daily = $daily;
  }
  
  public function getDaily()
  {
    return $this->daily;
  }
  
  public function setHourly(Hourly $hourly)
  {
    $this->hourly = $hourly;
  }
  
  public function getHourly()
  {
    return $this->hourly;
  }
  
  public function setMinutes(Minutes $minutes)
  {
    $this->minutes = $minutes;
  }
  
  public function getMinutes()
  {
    return $this->minutes;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setRowCountTest(RowCountTest $rowCountTest)
  {
    $this->rowCountTest = $rowCountTest;
  }
  
  public function getRowCountTest()
  {
    return $this->rowCountTest;
  }
}


class_alias(SqlCondition::class, 'Google_Service_Monitoring_SqlCondition');
