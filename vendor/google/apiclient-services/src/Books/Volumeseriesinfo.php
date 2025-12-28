<?php


namespace Google\Service\Books;

class Volumeseriesinfo extends \Google\Collection
{
  protected $collection_key = 'volumeSeries';
  
  public $bookDisplayNumber;
  
  public $kind;
  
  public $shortSeriesBookTitle;
  protected $volumeSeriesType = VolumeseriesinfoVolumeSeries::class;
  protected $volumeSeriesDataType = 'array';

  
  public function setBookDisplayNumber($bookDisplayNumber)
  {
    $this->bookDisplayNumber = $bookDisplayNumber;
  }
  
  public function getBookDisplayNumber()
  {
    return $this->bookDisplayNumber;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setShortSeriesBookTitle($shortSeriesBookTitle)
  {
    $this->shortSeriesBookTitle = $shortSeriesBookTitle;
  }
  
  public function getShortSeriesBookTitle()
  {
    return $this->shortSeriesBookTitle;
  }
  
  public function setVolumeSeries($volumeSeries)
  {
    $this->volumeSeries = $volumeSeries;
  }
  
  public function getVolumeSeries()
  {
    return $this->volumeSeries;
  }
}


class_alias(Volumeseriesinfo::class, 'Google_Service_Books_Volumeseriesinfo');
