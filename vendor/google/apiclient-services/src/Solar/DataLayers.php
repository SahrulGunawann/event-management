<?php


namespace Google\Service\Solar;

class DataLayers extends \Google\Collection
{
  
  public const IMAGERY_QUALITY_IMAGERY_QUALITY_UNSPECIFIED = 'IMAGERY_QUALITY_UNSPECIFIED';
  
  public const IMAGERY_QUALITY_HIGH = 'HIGH';
  
  public const IMAGERY_QUALITY_MEDIUM = 'MEDIUM';
  
  public const IMAGERY_QUALITY_LOW = 'LOW';
  
  public const IMAGERY_QUALITY_BASE = 'BASE';
  protected $collection_key = 'hourlyShadeUrls';
  
  public $annualFluxUrl;
  
  public $dsmUrl;
  
  public $hourlyShadeUrls;
  protected $imageryDateType = Date::class;
  protected $imageryDateDataType = '';
  protected $imageryProcessedDateType = Date::class;
  protected $imageryProcessedDateDataType = '';
  
  public $imageryQuality;
  
  public $maskUrl;
  
  public $monthlyFluxUrl;
  
  public $rgbUrl;

  
  public function setAnnualFluxUrl($annualFluxUrl)
  {
    $this->annualFluxUrl = $annualFluxUrl;
  }
  
  public function getAnnualFluxUrl()
  {
    return $this->annualFluxUrl;
  }
  
  public function setDsmUrl($dsmUrl)
  {
    $this->dsmUrl = $dsmUrl;
  }
  
  public function getDsmUrl()
  {
    return $this->dsmUrl;
  }
  
  public function setHourlyShadeUrls($hourlyShadeUrls)
  {
    $this->hourlyShadeUrls = $hourlyShadeUrls;
  }
  
  public function getHourlyShadeUrls()
  {
    return $this->hourlyShadeUrls;
  }
  
  public function setImageryDate(Date $imageryDate)
  {
    $this->imageryDate = $imageryDate;
  }
  
  public function getImageryDate()
  {
    return $this->imageryDate;
  }
  
  public function setImageryProcessedDate(Date $imageryProcessedDate)
  {
    $this->imageryProcessedDate = $imageryProcessedDate;
  }
  
  public function getImageryProcessedDate()
  {
    return $this->imageryProcessedDate;
  }
  
  public function setImageryQuality($imageryQuality)
  {
    $this->imageryQuality = $imageryQuality;
  }
  
  public function getImageryQuality()
  {
    return $this->imageryQuality;
  }
  
  public function setMaskUrl($maskUrl)
  {
    $this->maskUrl = $maskUrl;
  }
  
  public function getMaskUrl()
  {
    return $this->maskUrl;
  }
  
  public function setMonthlyFluxUrl($monthlyFluxUrl)
  {
    $this->monthlyFluxUrl = $monthlyFluxUrl;
  }
  
  public function getMonthlyFluxUrl()
  {
    return $this->monthlyFluxUrl;
  }
  
  public function setRgbUrl($rgbUrl)
  {
    $this->rgbUrl = $rgbUrl;
  }
  
  public function getRgbUrl()
  {
    return $this->rgbUrl;
  }
}


class_alias(DataLayers::class, 'Google_Service_Solar_DataLayers');
