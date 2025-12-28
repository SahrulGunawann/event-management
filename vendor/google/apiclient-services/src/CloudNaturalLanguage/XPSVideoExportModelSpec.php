<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVideoExportModelSpec extends \Google\Collection
{
  protected $collection_key = 'exportModelOutputConfig';
  protected $exportModelOutputConfigType = XPSExportModelOutputConfig::class;
  protected $exportModelOutputConfigDataType = 'array';

  
  public function setExportModelOutputConfig($exportModelOutputConfig)
  {
    $this->exportModelOutputConfig = $exportModelOutputConfig;
  }
  
  public function getExportModelOutputConfig()
  {
    return $this->exportModelOutputConfig;
  }
}


class_alias(XPSVideoExportModelSpec::class, 'Google_Service_CloudNaturalLanguage_XPSVideoExportModelSpec');
