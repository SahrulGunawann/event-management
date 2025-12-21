<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DeltaPresenceEstimationConfig extends \Google\Collection
{
  protected $collection_key = 'quasiIds';
  protected $auxiliaryTablesType = GooglePrivacyDlpV2StatisticalTable::class;
  protected $auxiliaryTablesDataType = 'array';
  protected $quasiIdsType = GooglePrivacyDlpV2QuasiId::class;
  protected $quasiIdsDataType = 'array';
  
  public $regionCode;

  
  public function setAuxiliaryTables($auxiliaryTables)
  {
    $this->auxiliaryTables = $auxiliaryTables;
  }
  
  public function getAuxiliaryTables()
  {
    return $this->auxiliaryTables;
  }
  
  public function setQuasiIds($quasiIds)
  {
    $this->quasiIds = $quasiIds;
  }
  
  public function getQuasiIds()
  {
    return $this->quasiIds;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(GooglePrivacyDlpV2DeltaPresenceEstimationConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2DeltaPresenceEstimationConfig');
