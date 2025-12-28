<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSImageExportModelSpec extends \Google\Collection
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


class_alias(XPSImageExportModelSpec::class, 'Google_Service_CloudNaturalLanguage_XPSImageExportModelSpec');
