<?php


namespace Google\Service\Books;

class Series extends \Google\Collection
{
  protected $collection_key = 'series';
  
  public $kind;
  protected $seriesType = SeriesSeries::class;
  protected $seriesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSeries($series)
  {
    $this->series = $series;
  }
  
  public function getSeries()
  {
    return $this->series;
  }
}


class_alias(Series::class, 'Google_Service_Books_Series');
