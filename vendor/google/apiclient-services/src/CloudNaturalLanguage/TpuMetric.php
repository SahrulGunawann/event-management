<?php


namespace Google\Service\CloudNaturalLanguage;

class TpuMetric extends \Google\Model
{
  public const TPU_TYPE_UNKNOWN_TPU_TYPE = 'UNKNOWN_TPU_TYPE';
  public const TPU_TYPE_TPU_V2_POD = 'TPU_V2_POD';
  public const TPU_TYPE_TPU_V2 = 'TPU_V2';
  public const TPU_TYPE_TPU_V3_POD = 'TPU_V3_POD';
  public const TPU_TYPE_TPU_V3 = 'TPU_V3';
  public const TPU_TYPE_TPU_V5_LITEPOD = 'TPU_V5_LITEPOD';
  
  public $tpuSec;
  
  public $tpuType;

  
  public function setTpuSec($tpuSec)
  {
    $this->tpuSec = $tpuSec;
  }
  
  public function getTpuSec()
  {
    return $this->tpuSec;
  }
  
  public function setTpuType($tpuType)
  {
    $this->tpuType = $tpuType;
  }
  
  public function getTpuType()
  {
    return $this->tpuType;
  }
}


class_alias(TpuMetric::class, 'Google_Service_CloudNaturalLanguage_TpuMetric');
