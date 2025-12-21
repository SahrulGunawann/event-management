<?php


namespace Google\Service\DisplayVideo;

class MeasurementConfig extends \Google\Model
{
  
  public $dv360ToCmCostReportingEnabled;
  
  public $dv360ToCmDataSharingEnabled;

  
  public function setDv360ToCmCostReportingEnabled($dv360ToCmCostReportingEnabled)
  {
    $this->dv360ToCmCostReportingEnabled = $dv360ToCmCostReportingEnabled;
  }
  
  public function getDv360ToCmCostReportingEnabled()
  {
    return $this->dv360ToCmCostReportingEnabled;
  }
  
  public function setDv360ToCmDataSharingEnabled($dv360ToCmDataSharingEnabled)
  {
    $this->dv360ToCmDataSharingEnabled = $dv360ToCmDataSharingEnabled;
  }
  
  public function getDv360ToCmDataSharingEnabled()
  {
    return $this->dv360ToCmDataSharingEnabled;
  }
}


class_alias(MeasurementConfig::class, 'Google_Service_DisplayVideo_MeasurementConfig');
