<?php


namespace Google\Service\DisplayVideo;

class Kpi extends \Google\Model
{
  
  public const KPI_TYPE_KPI_TYPE_UNSPECIFIED = 'KPI_TYPE_UNSPECIFIED';
  
  public const KPI_TYPE_KPI_TYPE_CPM = 'KPI_TYPE_CPM';
  
  public const KPI_TYPE_KPI_TYPE_CPC = 'KPI_TYPE_CPC';
  
  public const KPI_TYPE_KPI_TYPE_CPA = 'KPI_TYPE_CPA';
  
  public const KPI_TYPE_KPI_TYPE_CTR = 'KPI_TYPE_CTR';
  
  public const KPI_TYPE_KPI_TYPE_VIEWABILITY = 'KPI_TYPE_VIEWABILITY';
  
  public const KPI_TYPE_KPI_TYPE_CPIAVC = 'KPI_TYPE_CPIAVC';
  
  public const KPI_TYPE_KPI_TYPE_CPE = 'KPI_TYPE_CPE';
  
  public const KPI_TYPE_KPI_TYPE_CPV = 'KPI_TYPE_CPV';
  
  public const KPI_TYPE_KPI_TYPE_CLICK_CVR = 'KPI_TYPE_CLICK_CVR';
  
  public const KPI_TYPE_KPI_TYPE_IMPRESSION_CVR = 'KPI_TYPE_IMPRESSION_CVR';
  
  public const KPI_TYPE_KPI_TYPE_VCPM = 'KPI_TYPE_VCPM';
  
  public const KPI_TYPE_KPI_TYPE_VTR = 'KPI_TYPE_VTR';
  
  public const KPI_TYPE_KPI_TYPE_AUDIO_COMPLETION_RATE = 'KPI_TYPE_AUDIO_COMPLETION_RATE';
  
  public const KPI_TYPE_KPI_TYPE_VIDEO_COMPLETION_RATE = 'KPI_TYPE_VIDEO_COMPLETION_RATE';
  
  public const KPI_TYPE_KPI_TYPE_CPCL = 'KPI_TYPE_CPCL';
  
  public const KPI_TYPE_KPI_TYPE_CPCV = 'KPI_TYPE_CPCV';
  
  public const KPI_TYPE_KPI_TYPE_TOS10 = 'KPI_TYPE_TOS10';
  
  public const KPI_TYPE_KPI_TYPE_MAXIMIZE_PACING = 'KPI_TYPE_MAXIMIZE_PACING';
  
  public const KPI_TYPE_KPI_TYPE_CUSTOM_IMPRESSION_VALUE_OVER_COST = 'KPI_TYPE_CUSTOM_IMPRESSION_VALUE_OVER_COST';
  
  public const KPI_TYPE_KPI_TYPE_OTHER = 'KPI_TYPE_OTHER';
  
  public $kpiAlgorithmId;
  
  public $kpiAmountMicros;
  
  public $kpiPercentageMicros;
  
  public $kpiString;
  
  public $kpiType;

  
  public function setKpiAlgorithmId($kpiAlgorithmId)
  {
    $this->kpiAlgorithmId = $kpiAlgorithmId;
  }
  
  public function getKpiAlgorithmId()
  {
    return $this->kpiAlgorithmId;
  }
  
  public function setKpiAmountMicros($kpiAmountMicros)
  {
    $this->kpiAmountMicros = $kpiAmountMicros;
  }
  
  public function getKpiAmountMicros()
  {
    return $this->kpiAmountMicros;
  }
  
  public function setKpiPercentageMicros($kpiPercentageMicros)
  {
    $this->kpiPercentageMicros = $kpiPercentageMicros;
  }
  
  public function getKpiPercentageMicros()
  {
    return $this->kpiPercentageMicros;
  }
  
  public function setKpiString($kpiString)
  {
    $this->kpiString = $kpiString;
  }
  
  public function getKpiString()
  {
    return $this->kpiString;
  }
  
  public function setKpiType($kpiType)
  {
    $this->kpiType = $kpiType;
  }
  
  public function getKpiType()
  {
    return $this->kpiType;
  }
}


class_alias(Kpi::class, 'Google_Service_DisplayVideo_Kpi');
