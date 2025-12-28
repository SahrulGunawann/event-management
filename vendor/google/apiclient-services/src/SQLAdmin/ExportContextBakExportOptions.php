<?php


namespace Google\Service\SQLAdmin;

class ExportContextBakExportOptions extends \Google\Model
{
  
  public const BAK_TYPE_BAK_TYPE_UNSPECIFIED = 'BAK_TYPE_UNSPECIFIED';
  
  public const BAK_TYPE_FULL = 'FULL';
  
  public const BAK_TYPE_DIFF = 'DIFF';
  
  public const BAK_TYPE_TLOG = 'TLOG';
  
  public $bakType;
  
  public $copyOnly;
  
  public $differentialBase;
  
  public $exportLogEndTime;
  
  public $exportLogStartTime;
  
  public $stripeCount;
  
  public $striped;

  
  public function setBakType($bakType)
  {
    $this->bakType = $bakType;
  }
  
  public function getBakType()
  {
    return $this->bakType;
  }
  
  public function setCopyOnly($copyOnly)
  {
    $this->copyOnly = $copyOnly;
  }
  
  public function getCopyOnly()
  {
    return $this->copyOnly;
  }
  
  public function setDifferentialBase($differentialBase)
  {
    $this->differentialBase = $differentialBase;
  }
  
  public function getDifferentialBase()
  {
    return $this->differentialBase;
  }
  
  public function setExportLogEndTime($exportLogEndTime)
  {
    $this->exportLogEndTime = $exportLogEndTime;
  }
  
  public function getExportLogEndTime()
  {
    return $this->exportLogEndTime;
  }
  
  public function setExportLogStartTime($exportLogStartTime)
  {
    $this->exportLogStartTime = $exportLogStartTime;
  }
  
  public function getExportLogStartTime()
  {
    return $this->exportLogStartTime;
  }
  
  public function setStripeCount($stripeCount)
  {
    $this->stripeCount = $stripeCount;
  }
  
  public function getStripeCount()
  {
    return $this->stripeCount;
  }
  
  public function setStriped($striped)
  {
    $this->striped = $striped;
  }
  
  public function getStriped()
  {
    return $this->striped;
  }
}


class_alias(ExportContextBakExportOptions::class, 'Google_Service_SQLAdmin_ExportContextBakExportOptions');
