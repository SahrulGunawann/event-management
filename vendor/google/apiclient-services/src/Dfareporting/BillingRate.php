<?php


namespace Google\Service\Dfareporting;

class BillingRate extends \Google\Collection
{
  public const TYPE_AD_SERVING = 'AD_SERVING';
  public const TYPE_CLICKS = 'CLICKS';
  public const TYPE_MINIMUM_SERVICE = 'MINIMUM_SERVICE';
  public const TYPE_PATH_TO_CONVERSION = 'PATH_TO_CONVERSION';
  public const TYPE_RICH_MEDIA_INPAGE = 'RICH_MEDIA_INPAGE';
  public const TYPE_RICH_MEDIA_EXPANDING = 'RICH_MEDIA_EXPANDING';
  public const TYPE_RICH_MEDIA_FLOATING = 'RICH_MEDIA_FLOATING';
  public const TYPE_RICH_MEDIA_VIDEO = 'RICH_MEDIA_VIDEO';
  public const TYPE_RICH_MEDIA_TEASER = 'RICH_MEDIA_TEASER';
  public const TYPE_RICH_MEDIA_VPAID = 'RICH_MEDIA_VPAID';
  public const TYPE_INSTREAM_VIDEO = 'INSTREAM_VIDEO';
  public const TYPE_PIXEL = 'PIXEL';
  public const TYPE_TRACKING = 'TRACKING';
  public const TYPE_TRAFFICKING_FEATURE = 'TRAFFICKING_FEATURE';
  public const TYPE_CUSTOM_REPORTS = 'CUSTOM_REPORTS';
  public const TYPE_EXPOSURE_TO_CONVERSION = 'EXPOSURE_TO_CONVERSION';
  public const TYPE_DATA_TRANSFER = 'DATA_TRANSFER';
  public const TYPE_DATA_TRANSFER_SETUP = 'DATA_TRANSFER_SETUP';
  public const TYPE_STARTUP = 'STARTUP';
  public const TYPE_STATEMENT_OF_WORK = 'STATEMENT_OF_WORK';
  public const TYPE_PROVIDED_LIST = 'PROVIDED_LIST';
  public const TYPE_PROVIDED_LIST_SETUP = 'PROVIDED_LIST_SETUP';
  public const TYPE_ENHANCED_FORMATS = 'ENHANCED_FORMATS';
  public const TYPE_TRACKING_AD_IMPRESSIONS = 'TRACKING_AD_IMPRESSIONS';
  public const TYPE_TRACKING_AD_CLICKS = 'TRACKING_AD_CLICKS';
  public const TYPE_NIELSEN_DIGITAL_AD_RATINGS_FEE = 'NIELSEN_DIGITAL_AD_RATINGS_FEE';
  public const TYPE_INSTREAM_VIDEO_REDIRECT = 'INSTREAM_VIDEO_REDIRECT';
  public const TYPE_INSTREAM_VIDEO_VPAID = 'INSTREAM_VIDEO_VPAID';
  public const TYPE_DISPLAY_AD_SERVING = 'DISPLAY_AD_SERVING';
  public const TYPE_VIDEO_AD_SERVING = 'VIDEO_AD_SERVING';
  public const TYPE_AUDIO_AD_SERVING = 'AUDIO_AD_SERVING';
  public const TYPE_ADVANCED_DISPLAY_AD_SERVING = 'ADVANCED_DISPLAY_AD_SERVING';
  public const UNIT_OF_MEASURE_CPM = 'CPM';
  public const UNIT_OF_MEASURE_CPC = 'CPC';
  public const UNIT_OF_MEASURE_EA = 'EA';
  public const UNIT_OF_MEASURE_P2C = 'P2C';
  protected $collection_key = 'tieredRates';
  
  public $currencyCode;
  
  public $endDate;
  
  public $id;
  
  public $name;
  
  public $rateInMicros;
  
  public $startDate;
  protected $tieredRatesType = BillingRateTieredRate::class;
  protected $tieredRatesDataType = 'array';
  
  public $type;
  
  public $unitOfMeasure;

  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRateInMicros($rateInMicros)
  {
    $this->rateInMicros = $rateInMicros;
  }
  
  public function getRateInMicros()
  {
    return $this->rateInMicros;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setTieredRates($tieredRates)
  {
    $this->tieredRates = $tieredRates;
  }
  
  public function getTieredRates()
  {
    return $this->tieredRates;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUnitOfMeasure($unitOfMeasure)
  {
    $this->unitOfMeasure = $unitOfMeasure;
  }
  
  public function getUnitOfMeasure()
  {
    return $this->unitOfMeasure;
  }
}


class_alias(BillingRate::class, 'Google_Service_Dfareporting_BillingRate');
